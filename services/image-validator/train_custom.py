r"""Custom YOLOv8 training helper for Boracay Lost & Found item detection.

Usage:
    # 1. Check dataset structure and image/label counts without training:
    .\.venv\Scripts\python.exe train_custom.py --validate-only

    # 2. Train from pretrained yolov8n.pt and export boracay-items.pt:
    .\.venv\Scripts\python.exe train_custom.py --epochs 50 --batch 8 --device cpu
"""

from __future__ import annotations

import argparse
from dataclasses import dataclass
from pathlib import Path
import shutil
import sys
from typing import Any
import yaml

SERVICE_DIR = Path(__file__).resolve().parent
DEFAULT_DATA_YAML = SERVICE_DIR / "datasets" / "boracay-items" / "data.yaml"
DEFAULT_OUTPUT_WEIGHTS = SERVICE_DIR / "boracay-items.pt"
IMAGE_EXTENSIONS = {".jpg", ".jpeg", ".png", ".webp", ".bmp"}


@dataclass
class DatasetSummary:
    data_yaml: Path
    root_dir: Path
    class_names: list[str]
    train_images: int
    train_labels: int
    val_images: int
    val_labels: int

    @property
    def is_ready_for_training(self) -> bool:
        return self.train_images > 0 and self.train_labels > 0 and self.val_images > 0 and self.val_labels > 0 and len(self.class_names) > 0


def _resolve_split_dir(root_dir: Path, entry: str) -> Path:
    candidate = Path(entry)
    return candidate if candidate.is_absolute() else (root_dir / candidate).resolve()


def _count_split(images_dir: Path) -> tuple[int, int]:
    if not images_dir.exists():
        return 0, 0

    image_files = [p for p in images_dir.iterdir() if p.is_file() and p.suffix.lower() in IMAGE_EXTENSIONS]
    labels_dir = images_dir.parent / "labels"
    labeled = 0
    for img_path in image_files:
        label_file = labels_dir / f"{img_path.stem}.txt"
        if label_file.exists() and label_file.stat().st_size > 0:
            labeled += 1

    return len(image_files), labeled


def _parse_class_names(raw_names: Any) -> list[str]:
    if isinstance(raw_names, list):
        return [str(n).strip() for n in raw_names if str(n).strip()]
    if isinstance(raw_names, dict):
        return [str(raw_names[k]).strip() for k in sorted(raw_names.keys(), key=lambda x: int(x)) if str(raw_names[k]).strip()]
    return []


def inspect_dataset(data_yaml: Path) -> DatasetSummary:
    if not data_yaml.exists():
        raise FileNotFoundError(f"Dataset YAML not found: {data_yaml}")

    with data_yaml.open("r", encoding="utf-8") as fh:
        config = yaml.safe_load(fh) or {}

    raw_path = config.get("path")
    if raw_path:
        p = Path(str(raw_path))
        if p.is_absolute():
            root_dir = p
        elif (data_yaml.parent / p).exists():
            root_dir = (data_yaml.parent / p).resolve()
        else:
            root_dir = (SERVICE_DIR / p).resolve()
    else:
        root_dir = data_yaml.parent.resolve()

    train_rel = str(config.get("train", "train/images"))
    val_rel = str(config.get("val", "val/images"))

    train_dir = _resolve_split_dir(root_dir, train_rel)
    val_dir = _resolve_split_dir(root_dir, val_rel)

    for split_dir in (train_dir, val_dir):
        split_dir.mkdir(parents=True, exist_ok=True)
        (split_dir.parent / "labels").mkdir(parents=True, exist_ok=True)

    train_images, train_labels = _count_split(train_dir)
    val_images, val_labels = _count_split(val_dir)
    class_names = _parse_class_names(config.get("names"))

    return DatasetSummary(
        data_yaml=data_yaml.resolve(),
        root_dir=root_dir,
        class_names=class_names,
        train_images=train_images,
        train_labels=train_labels,
        val_images=val_images,
        val_labels=val_labels,
    )


def train_model(args: argparse.Namespace) -> int:
    summary = inspect_dataset(Path(args.data))

    print(f"Dataset YAML : {summary.data_yaml}")
    print(f"Dataset Root : {summary.root_dir}")
    print(f"Classes ({len(summary.class_names)}): {', '.join(summary.class_names) or '(none)'}")
    print(f"Train Split  : {summary.train_images} image(s), {summary.train_labels} non-empty label(s)")
    print(f"Val Split    : {summary.val_images} image(s), {summary.val_labels} non-empty label(s)")

    if not summary.is_ready_for_training:
        print(
            "\nDataset is not ready yet. Place labeled training images under train/images + train/labels "
            "and validation images under val/images + val/labels before training."
        )
        return 0 if args.validate_only else 1

    if args.validate_only:
        print("\nValidation OK. Dataset is ready for training.")
        return 0

    from ultralytics import YOLO

    base_ref = Path(args.base_model)
    if not base_ref.exists() and (SERVICE_DIR / args.base_model).exists():
        base_ref = SERVICE_DIR / args.base_model

    model = YOLO(str(base_ref))
    results = model.train(
        data=str(summary.data_yaml),
        epochs=args.epochs,
        imgsz=args.imgsz,
        batch=args.batch,
        device=args.device,
        project=str(SERVICE_DIR / "runs"),
        name=args.run_name,
        exist_ok=True,
    )

    save_dir = Path(getattr(results, "save_dir", SERVICE_DIR / "runs" / args.run_name))
    best_pt = save_dir / "weights" / "best.pt"
    if not best_pt.exists():
        print(f"Training completed but weights file was not found at: {best_pt}", file=sys.stderr)
        return 1

    output_path = Path(args.output)
    if not output_path.is_absolute():
        output_path = (SERVICE_DIR / output_path).resolve()

    shutil.copy2(best_pt, output_path)

    cache_file = SERVICE_DIR / ".clip_vocab_cache.pt"
    if cache_file.exists():
        cache_file.unlink()

    print(f"\nExported custom weights to: {output_path}")
    print(f'To activate in validator daemon: $env:BLF_IMG_YOLO_MODEL_NAME = "{output_path.name}"')
    return 0


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(description="Train custom YOLOv8 weights for Boracay Lost & Found.")
    parser.add_argument("--data", default=str(DEFAULT_DATA_YAML), help="Path to YOLO data.yaml file.")
    parser.add_argument("--base-model", default="yolov8n.pt", help="Base checkpoint for transfer learning.")
    parser.add_argument("--epochs", type=int, default=50, help="Number of training epochs.")
    parser.add_argument("--imgsz", type=int, default=640, help="Training image size.")
    parser.add_argument("--batch", type=int, default=8, help="Batch size.")
    parser.add_argument("--device", default="cpu", help="Training device (cpu, 0, etc.).")
    parser.add_argument("--run-name", default="boracay-items", help="Subfolder name inside runs/.")
    parser.add_argument("--output", default=str(DEFAULT_OUTPUT_WEIGHTS), help="Destination .pt filename/path.")
    parser.add_argument("--validate-only", action="store_true", help="Inspect dataset counts and exit.")
    return parser


if __name__ == "__main__":
    raise SystemExit(train_model(build_parser().parse_args()))
