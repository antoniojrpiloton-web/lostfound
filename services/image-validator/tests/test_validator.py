from io import BytesIO
from pathlib import Path
import numpy as np
from PIL import Image
from fastapi.testclient import TestClient

from app.config import settings
from app.detector import _box_iou, _merge_proposals
from app.main import app
from train_custom import inspect_dataset

client = TestClient(app)
HEADERS = {"X-Service-Token": settings.service_token}


def _to_jpeg(array: np.ndarray) -> bytes:
    buf = BytesIO()
    Image.fromarray(array.astype(np.uint8), mode="RGB").save(buf, format="JPEG", quality=92)
    return buf.getvalue()


def test_health_endpoint() -> None:
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json()["status"] == "ok"
    assert "yolo_enabled" in response.json()


def test_detect_endpoint_requires_token_and_returns_structure() -> None:
    unauth = client.post("/v1/detect", files={"image": ("a.jpg", b"123", "image/jpeg")})
    assert unauth.status_code == 401

    rng = np.random.default_rng(7)
    img = rng.integers(50, 210, size=(360, 480, 3), dtype=np.uint8)
    response = client.post(
        "/v1/detect",
        headers=HEADERS,
        files={"image": ("sample.jpg", _to_jpeg(img), "image/jpeg")},
    )
    assert response.status_code == 200
    payload = response.json()
    assert "detections" in payload
    assert "processing_summary" in payload


def test_merge_proposals_deduplicates_overlapping_boxes() -> None:
    proposals = [
        {"raw_class": "remote", "label": "Remote", "confidence": 0.74, "bbox": [100.0, 100.0, 300.0, 200.0]},
        {"raw_class": "cell phone", "label": "Cell Phone", "confidence": 0.56, "bbox": [102.0, 98.0, 298.0, 202.0]},
        {"raw_class": "wallet", "label": "Wallet", "confidence": 0.65, "bbox": [400.0, 300.0, 520.0, 400.0]},
    ]
    assert _box_iou(proposals[0]["bbox"], proposals[1]["bbox"]) > 0.90
    merged = _merge_proposals(proposals, iou_threshold=0.50)
    assert len(merged) == 2
    assert set(merged[0]["candidate_classes"]) == {"remote", "cell phone"}


def test_merge_proposals_suppresses_nested_label_graphics_and_tiny_noise() -> None:
    frame_area = 640.0 * 480.0
    proposals = [
        # Whole bottle
        {"raw_class": "bottle", "label": "Bottle", "confidence": 0.68, "bbox": [200.0, 80.0, 380.0, 430.0]},
        # Printed fruit logo nested completely inside the bottle box (high confidence, small IoU)
        {"raw_class": "mango", "label": "Mango", "confidence": 0.75, "bbox": [240.0, 220.0, 330.0, 310.0]},
        # Tiny background speck (< 1.8% of frame)
        {"raw_class": "coin", "label": "Coin", "confidence": 0.45, "bbox": [10.0, 10.0, 40.0, 40.0]},
    ]
    merged = _merge_proposals(proposals, iou_threshold=0.45, containment_threshold=0.65, frame_area=frame_area)
    assert len(merged) == 1
    assert merged[0]["raw_class"] == "bottle"


def test_rejects_unauthorized_request() -> None:
    response = client.post("/v1/validate", files={"image": ("a.jpg", b"123", "image/jpeg")})
    assert response.status_code == 401


def test_accepts_sharp_well_lit_image() -> None:
    rng = np.random.default_rng(42)
    img = rng.integers(70, 190, size=(480, 640, 3), dtype=np.uint8)
    response = client.post(
        "/v1/validate",
        headers=HEADERS,
        files={"image": ("good.jpg", _to_jpeg(img), "image/jpeg")},
        data={"category_key": "mobile-phones"},
    )
    assert response.status_code == 200
    assert response.json()["verdict"] == "accepted"


def test_rejects_blurry_flat_image() -> None:
    img = np.full((480, 640, 3), 128, dtype=np.uint8)
    response = client.post(
        "/v1/validate",
        headers=HEADERS,
        files={"image": ("blurry.jpg", _to_jpeg(img), "image/jpeg")},
    )
    assert response.status_code == 200
    payload = response.json()
    assert payload["verdict"] == "rejected"
    assert "The uploaded image is too blurry." in payload["messages"]


def test_rejects_dark_image() -> None:
    img = np.full((480, 640, 3), 10, dtype=np.uint8)
    response = client.post(
        "/v1/validate",
        headers=HEADERS,
        files={"image": ("dark.jpg", _to_jpeg(img), "image/jpeg")},
    )
    payload = response.json()
    assert payload["verdict"] == "rejected"
    assert "The image is too dark." in payload["messages"]


def test_rejects_overexposed_image() -> None:
    img = np.full((480, 640, 3), 252, dtype=np.uint8)
    response = client.post(
        "/v1/validate",
        headers=HEADERS,
        files={"image": ("bright.jpg", _to_jpeg(img), "image/jpeg")},
    )
    payload = response.json()
    assert payload["verdict"] == "rejected"
    assert "The image is overexposed." in payload["messages"]


def test_rejects_corrupted_image() -> None:
    response = client.post(
        "/v1/validate",
        headers=HEADERS,
        files={"image": ("corrupt.jpg", b"not-an-image-at-all", "image/jpeg")},
    )
    payload = response.json()
    assert payload["verdict"] == "rejected"
    assert "The image could not be processed." in payload["messages"]


def test_train_custom_inspect_dataset_counts_splits(tmp_path: Path) -> None:
    (tmp_path / "train" / "images").mkdir(parents=True)
    (tmp_path / "train" / "labels").mkdir(parents=True)
    (tmp_path / "val" / "images").mkdir(parents=True)
    (tmp_path / "val" / "labels").mkdir(parents=True)

    (tmp_path / "train" / "images" / "item1.jpg").write_bytes(b"jpg")
    (tmp_path / "train" / "labels" / "item1.txt").write_text("0 0.5 0.5 0.3 0.3\n", encoding="utf-8")
    (tmp_path / "val" / "images" / "item2.jpg").write_bytes(b"jpg")
    (tmp_path / "val" / "labels" / "item2.txt").write_text("1 0.5 0.5 0.4 0.4\n", encoding="utf-8")

    yaml_file = tmp_path / "data.yaml"
    yaml_file.write_text("path: .\ntrain: train/images\nval: val/images\nnames:\n  0: wallet\n  1: keys\n", encoding="utf-8")

    summary = inspect_dataset(yaml_file)
    assert summary.class_names == ["wallet", "keys"]
    assert summary.train_images == 1
    assert summary.train_labels == 1
    assert summary.val_images == 1
    assert summary.val_labels == 1
    assert summary.is_ready_for_training is True
