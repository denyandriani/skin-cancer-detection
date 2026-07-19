"""
Training script CNN untuk klasifikasi skin cancer (HAM10000 dataset)
Berdasarkan paper: Multi-Class Skin Cancer Detection Using CNN-Architecture Based Deep Learning Models
(Nanda, Rout, Kumari - Procedia Computer Science 260, 2025)

Struktur dataset yang diharapkan:
D:/dataset_ham10000/
├── HAM10000_images_part_1/
├── HAM10000_images_part_2/
└── HAM10000_metadata.csv

Cara pakai:
python train_cnn.py
"""

import os
import numpy as np
import pandas as pd
from tensorflow.keras.models import Sequential
from tensorflow.keras.layers import Conv2D, MaxPooling2D, Flatten, Dense, Dropout
from tensorflow.keras.preprocessing.image import ImageDataGenerator
from tensorflow.keras.utils import to_categorical
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from PIL import Image

# ============ KONFIGURASI ============
DATASET_ROOT = "D:/dataset_ham10000"
IMAGE_FOLDERS = [
    os.path.join(DATASET_ROOT, "HAM10000_images_part_1"),
    os.path.join(DATASET_ROOT, "HAM10000_images_part_2"),
]
METADATA_CSV = os.path.join(DATASET_ROOT, "HAM10000_metadata.csv")
IMG_SIZE = 128
BATCH_SIZE = 32
EPOCHS = 10
MODEL_OUTPUT = "model_cnn.h5"

# Label 7 kelas sesuai paper
CLASS_NAMES = ["akiec", "bcc", "bkl", "df", "mel", "nv", "vasc"]

# ============ 1. LOAD METADATA ============
print("Loading metadata...")
df = pd.read_csv(METADATA_CSV)
print(f"Total data: {len(df)}")
print(df['dx'].value_counts())

# ============ 2. BUAT MAPPING image_id -> path lengkap (cari di kedua folder) ============
print("\nMembangun index lokasi file gambar...")


def find_image_path(image_id):
    for folder in IMAGE_FOLDERS:
        candidate = os.path.join(folder, image_id + ".jpg")
        if os.path.exists(candidate):
            return candidate
    return None


df['image_path'] = df['image_id'].apply(find_image_path)
missing = df['image_path'].isna().sum()
if missing > 0:
    print(f"Peringatan: {missing} gambar tidak ditemukan di kedua folder, akan dilewati.")
df = df.dropna(subset=['image_path'])
print(f"Total data dengan gambar valid: {len(df)}")

# ============ 3. LOAD GAMBAR KE ARRAY ============
print("\nLoading images ke memory (bisa memakan waktu beberapa menit)...")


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

# ============ 5. SPLIT TRAIN:TEST = 80:20 (sesuai paper) ============
X_train, X_test, y_train, y_test = train_test_split(
    X, y_categorical, test_size=0.2, random_state=42, stratify=y_encoded
)
print(f"Train: {len(X_train)}, Test: {len(X_test)}")

# ============ 6. HANDLE CLASS IMBALANCE (augmentasi, mirip semangat mean sampling ala paper) ============
datagen = ImageDataGenerator(
    rotation_range=20,
    width_shift_range=0.1,
    height_shift_range=0.1,
    horizontal_flip=True,
    zoom_range=0.1,
)
datagen.fit(X_train)

# ============ 7. BANGUN ARSITEKTUR CNN (sesuai Tabel 2 paper: 12 layers, 4 conv, 2 dense) ============
model = Sequential([
    Conv2D(32, (3, 3), activation='relu', input_shape=(IMG_SIZE, IMG_SIZE, 3)),
    MaxPooling2D(2, 2),
    Conv2D(64, (3, 3), activation='relu'),
    MaxPooling2D(2, 2),
    Conv2D(128, (3, 3), activation='relu'),
    MaxPooling2D(2, 2),
    Conv2D(128, (3, 3), activation='relu'),
    MaxPooling2D(2, 2),
    Flatten(),
    Dense(256, activation='relu'),
    Dropout(0.5),
    Dense(7, activation='softmax'),  # 7 kelas, sesuai paper
])

model.compile(
    optimizer='adam',
    loss='categorical_crossentropy',
    metrics=['accuracy']
)

model.summary()

# ============ 8. TRAINING (10 epoch sesuai paper) ============
print("\nMulai training...")
history = model.fit(
    datagen.flow(X_train, y_train, batch_size=BATCH_SIZE),
    validation_data=(X_test, y_test),
    epochs=EPOCHS,
)

# ============ 9. EVALUASI ============
loss, acc = model.evaluate(X_test, y_test)
print(f"\nTest Accuracy: {acc:.4f}")
print(f"Test Loss: {loss:.4f}")

# ============ 10. SIMPAN MODEL ============
model.save(MODEL_OUTPUT)
print(f"\nModel disimpan sebagai {MODEL_OUTPUT}")
print("Copy file ini ke: storage/app/python/model_cnn.h5 di project Laravel")