import cv2
import numpy as np
import os
import sys
import json

# Path configuration
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
STORAGE_PATH = os.path.join(BASE_DIR, 'storage', 'app', 'public')
MODEL_DIR = os.path.join(BASE_DIR, 'storage', 'app', 'face_models')
CASCADE_FILENAME = 'haarcascade_frontalface_default.xml'
CASCADE_PATH = os.path.join(MODEL_DIR, CASCADE_FILENAME)

# Auto download XML if not exists
if not os.path.exists(CASCADE_PATH) or os.path.getsize(CASCADE_PATH) < 1000:
    import urllib.request
    url = "https://raw.githubusercontent.com/opencv/opencv/4.x/data/haarcascades/haarcascade_frontalface_default.xml"
    try:
        urllib.request.urlretrieve(url, CASCADE_PATH)
    except Exception as e:
        # Fallback to local cv2 folder if network fails
        CASCADE_PATH = cv2.data.haarcascades + CASCADE_FILENAME

face_cascade = cv2.getTickCount() # Dummy init
try:
    face_cascade = cv2.CascadeClassifier(CASCADE_PATH)
    if face_cascade.empty():
        # Retry with original fallback
        CASCADE_PATH = cv2.data.haarcascades + CASCADE_FILENAME
        face_cascade = cv2.CascadeClassifier(CASCADE_PATH)
except Exception as e:
    print(json.dumps({"success": False, "message": f"Could not load Haar Cascade: {str(e)}"}))
    sys.exit(1)

# LBPH parameters: radius=1, neighbors=8, grid_x=8, grid_y=8
recognizer = cv2.face.LBPHFaceRecognizer_create(1, 8, 8, 8)

def get_augmented_samples(face_roi):
    """
    Generate 3 light augmented samples per real photo.
    Kept minimal to avoid noise — real multi-angle photos do the heavy lifting.
    """
    samples = [face_roi]

    # Slight brightness boost (+15%)
    samples.append(cv2.convertScaleAbs(face_roi, alpha=1.15, beta=0))

    # Slight brightness reduction (-15%)
    samples.append(cv2.convertScaleAbs(face_roi, alpha=0.85, beta=0))

    return samples


def collect_face_from_image(img_path, clahe):
    """
    Read an image, detect face, return list of (face_roi_200x200) or empty list.
    """
    img = cv2.imread(img_path)
    if img is None:
        return []
    gray = clahe.apply(cv2.cvtColor(img, cv2.COLOR_BGR2GRAY))

    detected = face_cascade.detectMultiScale(
        gray, scaleFactor=1.1, minNeighbors=5, minSize=(50, 50)
    )

    if len(detected) == 0:
        # Fallback: resize full image as face
        return [cv2.resize(gray, (200, 200))]

    # Use the largest detected face
    detected = sorted(detected, key=lambda f: f[2] * f[3], reverse=True)
    x, y, w, h = detected[0]
    return [cv2.resize(gray[y:y + h, x:x + w], (200, 200))]


def train():
    """
    Train LBPH model.
    Supports two storage layouts:
      - NEW:    storage/app/public/faces/user_{id}/sample_1.png ... sample_5.png
      - LEGACY: storage/app/public/faces/user_{id}.png (single file, auto-augmented)
    """
    faces_dir = os.path.join(STORAGE_PATH, 'faces')
    if not os.path.exists(faces_dir):
        print(json.dumps({"success": False, "message": "Faces directory does not exist."}))
        return

    face_samples = []
    ids = []
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))

    # ── NEW LAYOUT: user_{id}/ folders ─────────────────────────
    for entry in os.scandir(faces_dir):
        if entry.is_dir() and entry.name.startswith('user_'):
            try:
                user_id = int(entry.name.split('_')[1])
            except (IndexError, ValueError):
                continue

            photo_count = 0
            for fname in os.listdir(entry.path):
                if fname.lower().endswith(('.png', '.jpg', '.jpeg')):
                    img_path = os.path.join(entry.path, fname)
                    rois = collect_face_from_image(img_path, clahe)
                    for roi in rois:
                        for sample in get_augmented_samples(roi):
                            face_samples.append(sample)
                            ids.append(user_id)
                        photo_count += 1

    # ── LEGACY LAYOUT: user_{id}.png single files ───────────────
    for filename in os.listdir(faces_dir):
        if filename.startswith('user_') and filename.endswith('.png') and os.path.isfile(
                os.path.join(faces_dir, filename)):
            try:
                user_id = int(filename.split('_')[1].split('.')[0])
            except (IndexError, ValueError):
                continue

            # Skip if already handled by folder layout
            folder_path = os.path.join(faces_dir, f'user_{user_id}')
            if os.path.isdir(folder_path):
                continue

            img_path = os.path.join(faces_dir, filename)
            rois = collect_face_from_image(img_path, clahe)
            for roi in rois:
                for sample in get_augmented_samples(roi):
                    face_samples.append(sample)
                    ids.append(user_id)

    if len(face_samples) == 0:
        print(json.dumps({"success": False, "message": "No face samples found for training."}))
        return

    recognizer.train(face_samples, np.array(ids))
    recognizer.write(os.path.join(MODEL_DIR, 'trainer.yml'))

    unique_users = len(set(ids))
    print(json.dumps({
        "success": True,
        "message": f"Model berhasil dilatih: {unique_users} karyawan, {len(face_samples)} total sampel."
    }))


def verify(user_id, image_path):
    """
    Verify if the face in image_path matches the user_id in the trained model.
    """
    model_path = os.path.join(MODEL_DIR, 'trainer.yml')
    if not os.path.exists(model_path):
        print(json.dumps({"success": False, "message": "Model not trained yet."}))
        return

    recognizer.read(model_path)
    
    full_image_path = os.path.join(BASE_DIR, 'storage', 'app', 'public', image_path)
    if not os.path.exists(full_image_path):
        print(json.dumps({"success": False, "message": "Target image not found."}))
        return

    img = cv2.imread(full_image_path)
    if img is None:
        print(json.dumps({"success": False, "message": "Failed to load image."}))
        return
        
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    
    # Use CLAHE for consistency with training
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8,8))
    gray = clahe.apply(gray)
    
    detected_faces = face_cascade.detectMultiScale(
        gray, 
        scaleFactor=1.1, 
        minNeighbors=5,
        minSize=(60, 60)
    )

    if len(detected_faces) == 0:
        # Fallback: Use the entire image
        face_roi = cv2.resize(gray, (200, 200))
    else:
        # Process only the largest detected face
        detected_faces = sorted(detected_faces, key=lambda f: f[2]*f[3], reverse=True)
        (x, y, w, h) = detected_faces[0]
        face_roi = cv2.resize(gray[y:y+h, x:x+w], (200, 200))
        
    id_predicted, confidence = recognizer.predict(face_roi)

    # LBPH Confidence: lower is better. 0 is perfect match.
    # Default threshold is 120 (more lenient). Can be customized via environment.
    CONFIDENCE_THRESHOLD = float(os.environ.get('FACE_THRESHOLD', 140.0))
    
    is_correct_user = (id_predicted == int(user_id))
    is_confident = (confidence < CONFIDENCE_THRESHOLD)
    match = is_correct_user and is_confident

    if match:
        message = "Wajah dikenali"
    elif not is_correct_user:
        message = f"Wajah terdeteksi sebagai User #{id_predicted} (bukan User #{user_id}). Pastikan Anda menggunakan foto Anda sendiri."
    else:
        message = f"Wajah cocok tetapi kemiripan kurang (confidence: {confidence:.1f}, threshold: {CONFIDENCE_THRESHOLD})"

    print(json.dumps({
        "success": True,
        "match": bool(match),
        "predicted_id": int(id_predicted),
        "confidence": float(confidence),
        "threshold": CONFIDENCE_THRESHOLD,
        "message": message
    }))

def identify(image_path):
    """
    Identify who the person in the image is, without knowing the user_id in advance.
    Returns the user_id with the best (lowest) confidence score if it passes the threshold.
    Used for kiosk mode where the system auto-identifies the employee.
    """
    model_path = os.path.join(MODEL_DIR, 'trainer.yml')
    if not os.path.exists(model_path):
        print(json.dumps({"success": False, "match": False, "message": "Model pengenalan wajah belum dilatih. Hubungi Admin."}))
        return

    recognizer.read(model_path)

    full_image_path = os.path.join(BASE_DIR, 'storage', 'app', 'public', image_path)
    if not os.path.exists(full_image_path):
        print(json.dumps({"success": False, "match": False, "message": "Gambar tidak ditemukan."}))
        return

    img = cv2.imread(full_image_path)
    if img is None:
        print(json.dumps({"success": False, "match": False, "message": "Gagal memuat gambar."}))
        return

    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    # Use CLAHE for consistency with training
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))
    gray = clahe.apply(gray)

    detected_faces = face_cascade.detectMultiScale(
        gray,
        scaleFactor=1.1,
        minNeighbors=5,
        minSize=(60, 60)
    )

    if len(detected_faces) == 0:
        # Fallback: Use the entire image
        face_roi = cv2.resize(gray, (200, 200))
    else:
        # Process only the largest detected face
        detected_faces = sorted(detected_faces, key=lambda f: f[2] * f[3], reverse=True)
        (x, y, w, h) = detected_faces[0]
        face_roi = cv2.resize(gray[y:y + h, x:x + w], (200, 200))

    id_predicted, confidence = recognizer.predict(face_roi)

    CONFIDENCE_THRESHOLD = float(os.environ.get('FACE_THRESHOLD', 140.0))
    is_confident = confidence < CONFIDENCE_THRESHOLD

    if is_confident:
        print(json.dumps({
            "success": True,
            "match": True,
            "user_id": int(id_predicted),
            "confidence": float(confidence),
            "threshold": CONFIDENCE_THRESHOLD,
            "message": f"Wajah dikenali sebagai User #{id_predicted}"
        }))
    else:
        print(json.dumps({
            "success": True,
            "match": False,
            "user_id": None,
            "confidence": float(confidence),
            "threshold": CONFIDENCE_THRESHOLD,
            "message": f"Wajah tidak dikenali (confidence: {confidence:.1f}, threshold: {CONFIDENCE_THRESHOLD}). Pastikan Anda sudah mendaftarkan wajah."
        }))


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"success": False, "message": "Usage: python recognizer.py [train|verify|identify] [args...]"}))
        sys.exit(1)

    mode = sys.argv[1]
    if mode == "train":
        train()
    elif mode == "verify":
        if len(sys.argv) < 4:
            print(json.dumps({"success": False, "message": "Usage: python recognizer.py verify [user_id] [image_path]"}))
        else:
            verify(sys.argv[2], sys.argv[3])
    elif mode == "identify":
        if len(sys.argv) < 3:
            print(json.dumps({"success": False, "message": "Usage: python recognizer.py identify [image_path]"}))
        else:
            identify(sys.argv[2])
    else:
        print(json.dumps({"success": False, "message": "Unknown mode"}))
