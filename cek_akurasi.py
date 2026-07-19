import os
import numpy as np
import pandas as pd
from PIL import Image
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from tensorflow.keras.utils import to_categorical
from tensorflow.keras.models import load_model

# ================= KONFIGURASI =================
DATASET_ROOT = "D:/dataset_ham10000"

IMAGE_FOLDERS = [
    os.path.join(DATASET_ROOT, "HAM10000_images_part_1"),
    os.path.join(DATASET_ROOT, "HAM10000_images_part_2"),
]

METADATA_CSV = os.path.join(DATASET_ROOT, "HAM10000_metadata.csv")

IMG_SIZE = 128

CLASS_NAMES = ["akiec", "bcc", "bkl", "df", "mel", "nv", "vasc"]

# ================= LOAD METADATA =================
print("Loading metadata...")

df = pd.read_csv(METADATA_CSV)

def find_image_path(image_id):
    for folder in IMAGE_FOLDERS:
        path = os.path.join(folder, image_id + ".jpg")
        if os.path.exists(path):
            return path
    return None

df["image_path"] = df["image_id"].apply(find_image_path)
df = df.dropna(subset=["image_path"])

print("Total data:", len(df))

# ================= LOAD IMAGE =================
def load_image(path):
    img = Image.open(path).convert("RGB")
    img = img.resize((IMG_SIZE, IMG_SIZE))
    return np.array(img) / 255.0

X = []
y = []

for i, row in enumerate(df.itertuples(), start=1):
    X.append(load_image(row.image_path))
    y.append(row.dx)

    if i % 1000 == 0:
        print(f"Progress {i}/{len(df)}")

X = np.array(X)

# ================= ENCODE LABEL =================
le = LabelEncoder()
le.fit(CLASS_NAMES)

y_encoded = le.transform(y)
y_categorical = to_categorical(y_encoded, num_classes=7)

# ================= TRAIN TEST SPLIT =================
X_train, X_test, y_train, y_test = train_test_split(
    X,
    y_categorical,
    test_size=0.2,
    random_state=42,
    stratify=y_encoded
)

# ================= LOAD MODEL =================
print("\nLoading model...")
model = load_model(
    r"C:\xampp\htdocs\skin-cancer-detection\skin-cancer-detection\storage\app\python\model_cnn.h5"
)

# ================= EVALUASI =================
print("\nEvaluasi model...")

loss, acc = model.evaluate(X_test, y_test, verbose=1)

print("\n====================")
print(f"Accuracy : {acc * 100:.2f}%")
print(f"Loss     : {loss:.4f}")
print("====================")