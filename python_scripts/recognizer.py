import os
import sys
import json
import cv2
import numpy as np

# Pastikan output menggunakan encoding UTF-8 untuk kompatibilitas Windows
sys.stdout.reconfigure(encoding='utf-8')

# Path lokasi model & classifier
MODEL_PATH = os.path.join(os.path.dirname(__file__), '../storage/app/face_models/trainer.yml')
STORAGE_FACES_PATH = os.path.join(os.path.dirname(__file__), '../storage/app/public/faces')
HAAR_XML = os.path.join(os.path.dirname(__file__), 'haarcascade_frontalface_default.xml')

# Gunakan Haar Cascade lokal atau fallback ke cv2 data bawaan
if os.path.exists(HAAR_XML):
    face_cascade = cv2.CascadeClassifier(HAAR_XML)
else:
    face_cascade = cv2.CascadeClassifier(cv2.data.haarcascades + 'haarcascade_frontalface_default.xml')

def create_lbph_recognizer():
    """
    Membuat instansiasi LBPHFaceRecognizer dengan tuning parameter optimal:
    - radius = 2 (jangkauan piksel lebih luas, tahan pergeseran pose)
    - neighbors = 16 (resolusi biner lebih tinggi)
    - grid_x = 8, grid_y = 8 (grid tekstur presisi)
    """
    return cv2.face.LBPHFaceRecognizer_create(
        radius=2,
        neighbors=16,
        grid_x=8,
        grid_y=8
    )

def train_faces():
    """
    Fungsi untuk melatih ulang seluruh sampel foto wajah karyawan.
    """
    recognizer = create_lbph_recognizer()
    faces = []
    labels = []

    if not os.path.exists(STORAGE_FACES_PATH):
        print(json.dumps({"success": False, "message": "Folder storage faces tidak ditemukan."}))
        return

    users_count = 0
    total_samples = 0

    for user_dir in os.listdir(STORAGE_FACES_PATH):
        user_path = os.path.join(STORAGE_FACES_PATH, user_dir)
        if not os.path.isdir(user_path):
            continue

        try:
            user_id = int(user_dir.replace('user_', ''))
        except ValueError:
            continue

        user_sample_count = 0
        for img_name in os.listdir(user_path):
            if not img_name.lower().endswith(('.png', '.jpg', '.jpeg')):
                continue

            img_file = os.path.join(user_path, img_name)
            img = cv2.imread(img_file, cv2.IMREAD_GRAYSCALE)
            if img is None:
                continue

            # Preprocessing 1: CLAHE untuk perataan kontras pencahayaan
            clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))
            img_equalized = clahe.apply(img)

            # Preprocessing 2: Bilateral Filter untuk menghilangkan noise bayangan tanpa mengaburkan edge
            img_filtered = cv2.bilateralFilter(img_equalized, 5, 75, 75)

            # Deteksi area wajah presisi
            detected = face_cascade.detectMultiScale(img_filtered, scaleFactor=1.1, minNeighbors=4, minSize=(60, 60))

            if len(detected) > 0:
                detected = sorted(detected, key=lambda f: f[2] * f[3], reverse=True)
                (x, y, w, h) = detected[0]
                face_roi = cv2.resize(img_filtered[y:y+h, x:x+w], (200, 200))
            else:
                face_roi = cv2.resize(img_filtered, (200, 200))

            faces.append(face_roi)
            labels.append(user_id)
            user_sample_count += 1
            total_samples += 1

        if user_sample_count > 0:
            users_count += 1

    if len(faces) == 0:
        print(json.dumps({"success": False, "message": "Tidak ada foto sampel wajah untuk dilatih."}))
        return

    os.makedirs(os.path.dirname(MODEL_PATH), exist_ok=True)
    recognizer.train(faces, np.array(labels))
    recognizer.write(MODEL_PATH)

    print(json.dumps({
        "success": True,
        "message": f"Model LBPH berhasil dilatih: {users_count} karyawan, {total_samples} total sampel."
    }))

def verify_face(user_id, image_relative_path):
    """
    Fungsi verifikasi spesifik 1 user_id (misal dari form izin).
    """
    if not os.path.exists(MODEL_PATH):
        print(json.dumps({"success": False, "match": False, "message": "Model trainer.yml belum dilatih."}))
        return

    full_img_path = os.path.join(os.path.dirname(__file__), '../storage/app/public', image_relative_path)
    if not os.path.exists(full_img_path):
        print(json.dumps({"success": False, "match": False, "message": "File foto selfie tidak ditemukan."}))
        return

    img = cv2.imread(full_img_path, cv2.IMREAD_GRAYSCALE)
    if img is None:
        print(json.dumps({"success": False, "match": False, "message": "Gagal membaca foto selfie."}))
        return

    # 1. Enforcement Single Face
    detected_all = face_cascade.detectMultiScale(img, scaleFactor=1.1, minNeighbors=4)
    if len(detected_all) > 1:
        print(json.dumps({
            "success": False,
            "match": False,
            "message": "Terdeteksi lebih dari satu wajah di kamera. Pastikan hanya ada satu orang di depan kamera."
        }))
        return

    if len(detected_all) == 0:
        print(json.dumps({
            "success": False,
            "match": False,
            "message": "Wajah tidak terdeteksi di dalam area fokus. Posisikan wajah tepat di depan kamera."
        }))
        return

    # Preprocessing
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))
    img_equalized = clahe.apply(img)
    img_filtered = cv2.bilateralFilter(img_equalized, 5, 75, 75)

    (x, y, w, h) = detected_all[0]
    face_roi = cv2.resize(img_filtered[y:y+h, x:x+w], (200, 200))

    recognizer = create_lbph_recognizer()
    recognizer.read(MODEL_PATH)

    id_predicted, confidence = recognizer.predict(face_roi)
    THRESHOLD = float(os.environ.get('FACE_THRESHOLD', 80.0))

    is_correct_user = (id_predicted == int(user_id))
    is_confident = (confidence < THRESHOLD)
    match = is_correct_user and is_confident

    if match:
        message = "Wajah cocok."
    elif not is_correct_user:
        message = f"Wajah terdeteksi sebagai User #{id_predicted} (bukan User #{user_id})."
    else:
        message = f"Wajah cocok tetapi kemiripan kurang (confidence: {confidence:.1f}, threshold: {THRESHOLD})."

    print(json.dumps({
        "success": True,
        "match": match,
        "confidence": float(confidence),
        "predicted_id": int(id_predicted),
        "threshold": THRESHOLD,
        "message": message
    }))

def identify_face(image_relative_path):
    """
    Fungsi identifikasi otomatis kiosk (mendeteksi siapa orang di depan kamera).
    """
    if not os.path.exists(MODEL_PATH):
        print(json.dumps({"success": False, "match": False, "user_id": None, "message": "Model trainer.yml belum dilatih."}))
        return

    full_img_path = os.path.join(os.path.dirname(__file__), '../storage/app/public', image_relative_path)
    if not os.path.exists(full_img_path):
        print(json.dumps({"success": False, "match": False, "user_id": None, "message": "File foto uji tidak ditemukan."}))
        return

    img = cv2.imread(full_img_path, cv2.IMREAD_GRAYSCALE)
    if img is None:
        print(json.dumps({"success": False, "match": False, "user_id": None, "message": "Gagal membaca foto uji."}))
        return

    # 1. Enforcement Single Face
    detected_all = face_cascade.detectMultiScale(img, scaleFactor=1.1, minNeighbors=4)
    if len(detected_all) > 1:
        print(json.dumps({
            "success": False,
            "match": False,
            "user_id": None,
            "message": "Terdeteksi lebih dari satu wajah di kamera. Pastikan hanya ada satu orang di depan kamera."
        }))
        return

    if len(detected_all) == 0:
        print(json.dumps({
            "success": False,
            "match": False,
            "user_id": None,
            "message": "Wajah tidak terdeteksi di dalam area fokus. Posisikan wajah tepat di depan kamera."
        }))
        return

    # Preprocessing
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))
    img_equalized = clahe.apply(img)
    img_filtered = cv2.bilateralFilter(img_equalized, 5, 75, 75)

    (x, y, w, h) = detected_all[0]
    face_roi = cv2.resize(img_filtered[y:y+h, x:x+w], (200, 200))

    recognizer = create_lbph_recognizer()
    recognizer.read(MODEL_PATH)

    id_predicted, confidence = recognizer.predict(face_roi)
    THRESHOLD = float(os.environ.get('FACE_THRESHOLD', 80.0))

    is_confident = confidence < THRESHOLD

    if is_confident:
        print(json.dumps({
            "success": True,
            "match": True,
            "user_id": int(id_predicted),
            "confidence": float(confidence),
            "threshold": THRESHOLD,
            "message": f"Wajah dikenali sebagai User #{id_predicted}"
        }))
    else:
        print(json.dumps({
            "success": True,
            "match": False,
            "user_id": None,
            "confidence": float(confidence),
            "threshold": THRESHOLD,
            "message": f"Wajah tidak cocok (confidence: {confidence:.1f}, threshold: {THRESHOLD})."
        }))

if __name__ == "__main__":
    if len(sys.argv) < 2:
        sys.exit(1)

    command = sys.argv[1]
    if command == "train":
        train_faces()
    elif command == "verify" and len(sys.argv) >= 4:
        verify_face(sys.argv[2], sys.argv[3])
    elif command == "identify" and len(sys.argv) >= 3:
        identify_face(sys.argv[2])
