"""
Evaluasi model CNN yang sudah di-training (skin cancer HAM10000)
Menggunakan split train/test yang identik dengan train_cnn.py
"""

import os
import numpy as np
import pandas as pd
from tensorflow.keras.models import load_model
from tensorflow.keras.utils import to_categorical
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from sklearn.metrics import classification_report, confusion_matrix
from PIL import Image

# ============ KONFIGURASI (sama persis dengan train_cnn.py) ============
DATASET_ROOT = "D:/dataset_ham10000"
IMAGE_FOLDERS = [
    os.path.join(DATASET_ROOT, "HAM10000_images_part_1"),
    os.path.join(DATASET_ROOT, "HAM10000_images_part_2"),
]
METADATA_CSV = os.path.join(DATASET_ROOT, "HAM10000_metadata.csv")
IMG_SIZE = 128
MODEL_PATH = "model_cnn.h5"
CLASS_NAMES = ["akiec", "bcc", "bkl", "df", "mel", "nv", "vasc"]

# ============ 1. LOAD METADATA ============
print("Loading metadata...")
df = pd.read_csv(METADATA_CSV)

# ============ 2. MAPPING image_id -> path lengkap ============
def find_image_path(image_id):
    for folder in IMAGE_FOLDERS:
        candidate = os.path.join(folder, image_id + ".jpg")
        if os.path.exists(candidate):
            return candidate
    return None

df['image_path'] = df['image_id'].apply(find_image_path)
df = df.dropna(subset=['image_path'])
print(f"Total data dengan gambar valid: {len(df)}")

# ============ 3. LOAD GAMBAR ============
print("Loading images ke memory (bisa memakan waktu beberapa menit)...")

def load_image(path):
    img = Image.open(path).convert("RGB").resize((IMG_SIZE, IMG_SIZE))
    return np.array(img) / 255.0

X = []
y = []
for i, row in enumerate(df.itertuples(), start=1):
    try:
        img_array = load_image(row.image_path)
        X.append(img_array)
        y.append(row.dx)
    except Exception as e:
        print(f"  Gagal load {row.image_path}: {e}")
        continue
    if i % 1000 == 0:
        print(f"  Progress: {i}/{len(df)}")

X = np.array(X)
print(f"Total gambar berhasil diload: {len(X)}")

# ============ 4. ENCODE LABEL ============
le = LabelEncoder()
le.fit(CLASS_NAMES)
y_encoded = le.transform(y)
y_categorical = to_categorical(y_encoded, num_classes=7)

# ============ 5. SPLIT (harus identik dengan train_cnn.py) ============
X_train, X_test, y_train, y_test = train_test_split(
    X, y_categorical, test_size=0.2, random_state=42, stratify=y_encoded
)
print(f"Train: {len(X_train)}, Test: {len(X_test)}")

# ============ 6. LOAD MODEL & EVALUASI ============
print("\nLoading model...")
model = load_model(MODEL_PATH)

test_loss, test_accuracy = model.evaluate(X_test, y_test, verbose=1)
print(f"\nHasil Evaluasi Model pada Data Test:")
print(f"Test Loss     : {test_loss:.4f}")
print(f"Test Accuracy : {test_accuracy:.4f}")

# ============ 7. CLASSIFICATION REPORT & CONFUSION MATRIX ============
y_pred = model.predict(X_test)
y_pred_classes = np.argmax(y_pred, axis=1)
y_true_classes = np.argmax(y_test, axis=1)

print("\nClassification Report:")
print(classification_report(y_true_classes, y_pred_classes, target_names=CLASS_NAMES))

print("\nConfusion Matrix:")
print(confusion_matrix(y_true_classes, y_pred_classes))