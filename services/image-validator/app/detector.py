from io import BytesIO
from pathlib import Path
from typing import Any
from PIL import Image, UnidentifiedImageError

from app.config import Settings
from app.validator import _load_clip

_YOLO_CACHE: dict[str, Any] = {}
_CLIP_VOCAB_CACHE: dict[str, Any] = {}

IGNORED_OPERATOR_CLASSES: set[str] = {
    "person",
    "man",
    "woman",
    "boy",
    "girl",
    "human face",
    "human head",
    "human hand",
    "human arm",
    "human leg",
    "human body",
    "human hair",
    "human eye",
    "human nose",
    "human mouth",
    "human ear",
    "human beard",
    "clothing",
    "shirt",
    "trousers",
    "chair",
    "couch",
    "bed",
    "dining table",
    "table",
    "door",
    "window",
    "window blind",
    "curtain",
    "shower curtain",
    "wall clock",
    "shelf",
    "cabinetry",
    "cupboard",
    "closet",
    "wardrobe",
    "bookcase",
    "chest of drawers",
    "mirror",
    "television",
    "fashion accessory",
    "poster",
    "picture frame",
    "billboard",
}

# Only collapse exact COCO vs OpenImages V7 spelling duplicates after scoring
_EXACT_SYNONYM_GROUPS: dict[str, str] = {
    "remote": "remote control",
    "cell phone": "mobile phone",
    "glasses": "eyeglasses",
    "hair drier": "hair dryer",
    "potted plant": "houseplant",
}

_NEGATIVE_FILTERS: list[tuple[str, str]] = [
    ("__neg_human", "a close-up of a human face, head, fingers, hand, or person"),
    ("__neg_bg", "a plain wall, ceiling, floor, or empty background"),
    ("__neg_curtain", "hanging window curtains, drapes, or window blinds in a room"),
    ("__neg_room", "a clothes rack, closet, shelf, cabinet, or doorway inside a room"),
    ("__neg_shirt", "a person wearing a shirt, t-shirt, or collar"),
    ("__neg_label", "a printed logo, label, text, or illustration on a product package"),
]


def _load_yolo_model(model_name: str) -> tuple[Any, str] | None:
    if model_name in _YOLO_CACHE:
        return _YOLO_CACHE[model_name]

    try:
        from ultralytics import YOLO

        base_dir = Path(__file__).resolve().parent.parent
        local_model = base_dir / model_name
        model_ref = str(local_model) if local_model.exists() else model_name

        model = YOLO(model_ref)
        bundle = (model, f"ultralytics:{model_name}")
        _YOLO_CACHE[model_name] = bundle
        return bundle
    except Exception:
        _YOLO_CACHE[model_name] = None
        return None


def _box_area(bbox: list[float]) -> float:
    return max(1.0, (bbox[2] - bbox[0]) * (bbox[3] - bbox[1]))


def _box_iou(b1: list[float], b2: list[float]) -> float:
    x1 = max(b1[0], b2[0])
    y1 = max(b1[1], b2[1])
    x2 = min(b1[2], b2[2])
    y2 = min(b1[3], b2[3])
    inter = max(0.0, x2 - x1) * max(0.0, y2 - y1)
    area1 = _box_area(b1)
    area2 = _box_area(b2)
    return inter / (area1 + area2 - inter)


def _box_containment(inner: list[float], outer: list[float]) -> float:
    x1 = max(inner[0], outer[0])
    y1 = max(inner[1], outer[1])
    x2 = min(inner[2], outer[2])
    y2 = min(inner[3], outer[3])
    inter = max(0.0, x2 - x1) * max(0.0, y2 - y1)
    return inter / _box_area(inner)


def _collect_proposals(
    model_bundle: tuple[Any, str],
    pil_image: Image.Image,
    conf_thresh: float,
    include_person: bool,
) -> list[dict[str, Any]]:
    yolo_model, model_tag = model_bundle
    results = yolo_model.predict(
        source=pil_image,
        conf=conf_thresh,
        verbose=False,
        device="cpu",
    )

    items: list[dict[str, Any]] = []
    if results and len(results) > 0:
        res = results[0]
        names = getattr(res, "names", {}) or {}
        boxes = getattr(res, "boxes", None)

        if boxes is not None:
            for idx in range(len(boxes)):
                cls_id = int(boxes.cls[idx].item())
                raw_class = str(names.get(cls_id, f"class_{cls_id}")).strip().lower()
                conf = float(boxes.conf[idx].item())
                x1, y1, x2, y2 = [float(v) for v in boxes.xyxy[idx].tolist()]

                if not include_person and raw_class in IGNORED_OPERATOR_CLASSES:
                    continue

                items.append({
                    "raw_class": raw_class,
                    "label": raw_class.replace("_", " ").title(),
                    "confidence": round(conf, 4),
                    "bbox": [x1, y1, x2, y2],
                    "source_model": model_tag,
                })

    return items


def _merge_proposals(
    proposals: list[dict[str, Any]],
    iou_threshold: float = 0.45,
    containment_threshold: float = 0.65,
    frame_area: float | None = None,
) -> list[dict[str, Any]]:
    # Filter tiny specks (< 1.8% of frame) when frame size is known
    filtered = []
    for prop in proposals:
        if frame_area and frame_area > 0:
            area_ratio = _box_area(prop["bbox"]) / frame_area
            if area_ratio < 0.018:
                continue
        filtered.append(prop)

    ordered = sorted(filtered, key=lambda d: d["confidence"], reverse=True)
    merged: list[dict[str, Any]] = []

    for prop in ordered:
        prop_area = _box_area(prop["bbox"])
        matched_cluster = None
        replace_idx = None

        for idx, existing in enumerate(merged):
            existing_area = _box_area(existing["bbox"])
            iou = _box_iou(prop["bbox"], existing["bbox"])

            if iou >= iou_threshold:
                matched_cluster = existing
                break

            # Sub-box nested inside existing larger outer object (e.g. papaya graphic on a bottle)
            if prop_area < existing_area and _box_containment(prop["bbox"], existing["bbox"]) >= containment_threshold:
                existing_is_huge_backdrop = (
                    frame_area is not None
                    and frame_area > 0
                    and (existing_area / frame_area) > 0.85
                    and existing["confidence"] < 0.35
                )
                if not existing_is_huge_backdrop:
                    matched_cluster = existing
                    break

            # Existing smaller sub-box is nested inside this larger outer object
            if existing_area < prop_area and _box_containment(existing["bbox"], prop["bbox"]) >= containment_threshold:
                prop_is_huge_backdrop = (
                    frame_area is not None
                    and frame_area > 0
                    and (prop_area / frame_area) > 0.85
                    and prop["confidence"] < 0.35
                )
                if not prop_is_huge_backdrop:
                    replace_idx = idx
                    break

        if matched_cluster is not None:
            if prop["raw_class"] not in matched_cluster["candidate_classes"]:
                matched_cluster["candidate_classes"].append(prop["raw_class"])
            continue

        prop_copy = dict(prop)
        if replace_idx is not None:
            inner = merged[replace_idx]
            prop_copy["candidate_classes"] = list(dict.fromkeys([prop["raw_class"], *inner.get("candidate_classes", [])]))
            merged[replace_idx] = prop_copy
            continue

        prop_copy["candidate_classes"] = [prop["raw_class"]]
        merged.append(prop_copy)

    # Final containment cleanup pass in case replacement exposed a nested pair
    cleaned: list[dict[str, Any]] = []
    for candidate in merged:
        c_area = _box_area(candidate["bbox"])
        nested_in_cleaned = False
        for kept in cleaned:
            k_area = _box_area(kept["bbox"])
            if c_area < k_area and _box_containment(candidate["bbox"], kept["bbox"]) >= containment_threshold:
                nested_in_cleaned = True
                break
        if not nested_in_cleaned:
            cleaned.append(candidate)

    return cleaned


def _build_open_vocabulary(model_bundles: list[tuple[Any, str]]) -> list[str]:
    vocab: set[str] = set()
    for yolo_model, _ in model_bundles:
        names = getattr(yolo_model, "names", {}) or {}
        for name in names.values():
            normalized = str(name).strip().lower()
            if normalized and normalized not in IGNORED_OPERATOR_CLASSES and not normalized.startswith("class_"):
                vocab.add(normalized)
    return sorted(vocab)


def _get_open_vocab_features(
    clip_bundle: tuple[Any, Any, Any, Any],
    settings: Settings,
    model_bundles: list[tuple[Any, str]],
) -> tuple[Any, list[tuple[str, bool]]]:
    model, _, tokenizer, torch = clip_bundle
    vocab = _build_open_vocabulary(model_bundles)
    cache_key = f"{settings.clip_model_name}:{settings.clip_pretrained}:n={len(vocab)}:neg={len(_NEGATIVE_FILTERS)}"

    if cache_key in _CLIP_VOCAB_CACHE:
        return _CLIP_VOCAB_CACHE[cache_key]

    base_dir = Path(__file__).resolve().parent.parent
    disk_cache_path = base_dir / ".clip_vocab_cache.pt"

    if disk_cache_path.exists():
        try:
            saved = torch.load(disk_cache_path, map_location="cpu", weights_only=True)
            if saved.get("cache_key") == cache_key and "features" in saved and "meta" in saved:
                bundle = (saved["features"], saved["meta"])
                _CLIP_VOCAB_CACHE[cache_key] = bundle
                return bundle
        except Exception:
            pass

    prompts = [f"a clear photo of a {cls_name}" for cls_name in vocab] + [p for _, p in _NEGATIVE_FILTERS]
    meta: list[tuple[str, bool]] = [(cls_name, False) for cls_name in vocab] + [(key, True) for key, _ in _NEGATIVE_FILTERS]

    tokens = tokenizer(prompts)
    chunks = []
    batch_size = 128
    with torch.no_grad():
        for start in range(0, len(tokens), batch_size):
            batch_feat = model.encode_text(tokens[start : start + batch_size])
            chunks.append(batch_feat)
        text_features = torch.cat(chunks, dim=0)
        text_features = text_features / text_features.norm(dim=-1, keepdim=True)

    try:
        torch.save({"cache_key": cache_key, "features": text_features, "meta": meta}, disk_cache_path)
    except Exception:
        pass

    result = (text_features, meta)
    _CLIP_VOCAB_CACHE[cache_key] = result
    return result


def _verify_crop_with_open_clip(
    clip_bundle: tuple[Any, Any, Any, Any],
    settings: Settings,
    model_bundles: list[tuple[Any, str]],
    pil_image: Image.Image,
    proposal: dict[str, Any],
) -> tuple[str, str, float, bool]:
    model, preprocess, _, torch = clip_bundle
    text_features, meta = _get_open_vocab_features(clip_bundle, settings, model_bundles)

    width, height = pil_image.size
    x1, y1, x2, y2 = proposal["bbox"]
    pad_x = (x2 - x1) * 0.05
    pad_y = (y2 - y1) * 0.05
    crop = pil_image.crop((
        max(0.0, x1 - pad_x),
        max(0.0, y1 - pad_y),
        min(float(width), x2 + pad_x),
        min(float(height), y2 + pad_y),
    ))

    with torch.no_grad():
        img_tensor = preprocess(crop).unsqueeze(0)
        img_features = model.encode_image(img_tensor)
        img_features = img_features / img_features.norm(dim=-1, keepdim=True)
        probs = (100.0 * img_features @ text_features.T).softmax(dim=-1)[0]

    # Sum exact COCO/OIV7 synonym duplicates without constraining open classes
    aggregated: dict[str, float] = {}
    is_neg_map: dict[str, bool] = {}
    raw_probs = probs.tolist()

    for idx, prob in enumerate(raw_probs):
        cls_name, is_neg = meta[idx]
        canonical = cls_name if is_neg else _EXACT_SYNONYM_GROUPS.get(cls_name, cls_name)
        aggregated[canonical] = aggregated.get(canonical, 0.0) + float(prob)
        is_neg_map[canonical] = is_neg_map.get(canonical, False) or is_neg

    best_class = max(aggregated.items(), key=lambda kv: kv[1])
    raw_class, confidence = best_class
    is_reject = bool(is_neg_map.get(raw_class, False))
    label = raw_class.replace("_", " ").title()

    return raw_class, label, confidence, is_reject


def _format_detection(
    raw_class: str,
    label: str,
    confidence: float,
    bbox: list[float],
    width: int,
    height: int,
) -> dict[str, Any]:
    x1, y1, x2, y2 = bbox
    return {
        "raw_class": raw_class,
        "label": label,
        "confidence": round(confidence, 4),
        "bbox": [round(x1, 1), round(y1, 1), round(x2, 1), round(y2, 1)],
        "bbox_norm": [
            round(x1 / max(width, 1), 4),
            round(y1 / max(height, 1), 4),
            round(x2 / max(width, 1), 4),
            round(y2 / max(height, 1), 4),
        ],
    }


def _load_yolo(settings: Settings) -> tuple[Any, str] | None:
    if not settings.enable_yolo:
        return None
    return _load_yolo_model(settings.yolo_model_name)


def detect_objects_in_bytes(
    raw_bytes: bytes,
    settings: Settings,
    confidence: float | None = None,
    include_person: bool = False,
) -> dict[str, Any]:
    conf_thresh = float(confidence if confidence is not None else settings.yolo_confidence_threshold)

    try:
        with Image.open(BytesIO(raw_bytes)) as img:
            pil_image = img.convert("RGB")
            width, height = pil_image.size
    except (UnidentifiedImageError, OSError, ValueError):
        return {
            "available": False,
            "model_version": "none",
            "image_width": None,
            "image_height": None,
            "detections": [],
            "processing_summary": {
                "algorithm": "YOLO",
                "steps": ["Unable to decode uploaded or captured image frame."],
            },
            "reason": "Unable to decode image.",
        }

    yolo_bundle = _load_yolo(settings)
    if yolo_bundle is None:
        return {
            "available": False,
            "model_version": "none",
            "image_width": width,
            "image_height": height,
            "detections": [],
            "processing_summary": {
                "algorithm": "YOLO",
                "steps": ["YOLO model is disabled or unavailable."],
            },
            "reason": "YOLO model is disabled or could not be loaded.",
        }

    active_bundles: list[tuple[Any, str]] = [yolo_bundle]
    fallback_name = getattr(settings, "yolo_fallback_model_name", None)
    if fallback_name and fallback_name != settings.yolo_model_name:
        fallback_bundle = _load_yolo_model(fallback_name)
        if fallback_bundle is not None:
            active_bundles.append(fallback_bundle)

    clip_bundle = _load_clip(settings)
    proposal_conf = min(conf_thresh, 0.22) if clip_bundle is not None else conf_thresh

    proposals: list[dict[str, Any]] = []
    for bundle in active_bundles:
        proposals.extend(_collect_proposals(bundle, pil_image, proposal_conf, include_person))

    frame_area = float(max(width, 1) * max(height, 1))
    merged = _merge_proposals(proposals, iou_threshold=0.45, containment_threshold=0.65, frame_area=frame_area)

    detections: list[dict[str, Any]] = []
    if clip_bundle is not None:
        vocab_count = len(_build_open_vocabulary(active_bundles))
        active_model_version = f"open-hybrid:{settings.yolo_model_name}+{settings.clip_model_name} ({vocab_count} classes)"
        for prop in merged[:4]:
            raw_class, label, clip_prob, is_reject = _verify_crop_with_open_clip(
                clip_bundle,
                settings,
                active_bundles,
                pil_image,
                prop,
            )
            if is_reject:
                continue
            if clip_prob < conf_thresh:
                continue
            detections.append(_format_detection(raw_class, label, clip_prob, prop["bbox"], width, height))

        detections.sort(key=lambda d: d["confidence"], reverse=True)
        # Drop weak secondary clutter if a strong primary object dominates
        if len(detections) > 1:
            top_conf = detections[0]["confidence"]
            min_secondary = max(conf_thresh, top_conf * 0.65)
            detections = [detections[0]] + [d for d in detections[1:] if d["confidence"] >= min_secondary]
        steps = [
            "1. Decode RGB frame from live camera or uploaded image.",
            f"2. Run Dual-YOLOv8 localization ({settings.yolo_model_name} + OIV7) at proposal conf >= {proposal_conf:.2f}.",
            f"3. Classify each cropped region zero-shot across {vocab_count} open-world classes with OpenCLIP ({settings.clip_model_name}) at conf >= {conf_thresh:.2f}.",
            "4. Filter out human/background noise and suggest closest Boracay Lost & Found category if applicable.",
        ]
        algorithm = f"Open-Vocabulary Hybrid Detection ({vocab_count} classes)"
    else:
        active_model_version = yolo_bundle[1]
        for prop in merged:
            if prop["confidence"] < conf_thresh:
                continue
            detections.append(
                _format_detection(prop["raw_class"], prop["label"], prop["confidence"], prop["bbox"], width, height)
            )
        detections.sort(key=lambda d: d["confidence"], reverse=True)
        steps = [
            "1. Decode RGB frame from live camera or uploaded image.",
            f"2. Run YOLOv8 object detector ({active_model_version}) at conf >= {conf_thresh:.2f}.",
            "3. Extract raw predicted class labels, confidence scores, and bounding boxes.",
            "4. Send clean frame to Laravel for category suggestion & matching.",
        ]
        algorithm = "YOLOv8 Dual-Model Detection (COCO + OpenImages V7)"

    return {
        "available": True,
        "model_version": active_model_version,
        "image_width": width,
        "image_height": height,
        "detections": detections[:10],
        "processing_summary": {
            "algorithm": algorithm,
            "confidence_threshold": conf_thresh,
            "detected_count": len(detections[:10]),
            "steps": steps,
        },
        "reason": None,
    }
