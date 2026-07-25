import cv2
import numpy as np
import os
import sys
import json

# Path configuration
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
STORAGE_PATH = os.path.join(BASE_DIR, 'storage', 'app', 'public')
MODEL_DIR = os.path.join(BASE_DIR, 'storage', 'app', 'face_models')
CASCADE_PATH = cv2.data.haarcascades + 'haarcascade_frontalface_default.xml'

# Ensure directories exist
if not os.path.exists(MODEL_DIR):
    os.makedirs(MODEL_DIR)

face_cascade = cv2.getTickCount() # Dummy init
try:
    face_cascade = cv2.CascadeClassifier(CASCADE_PATH)
except Exception as e:
    print(json.dumps({"success": False, "message": f"Could not load Haar Cascade: {str(e)}"}))
    sys.exit(1)

# LBPH parameters: radius=1, neighbors=8, grid_x=8, grid_y=8
recognizer = cv2.face.LBPHFaceRecognizer_create(1, 8, 8, 8)

def get_augmented_samples(face_roi):
    """
    Generate 6 augmented face samples from a single face ROI.
    """
    samples = []
    
    # 1. Original
    samples.append(face_roi)
    
    # 2. Flipped
    samples.append(cv2.flip(face_roi, 1))

    # 3. Slightly rotated (5 degrees)
    rows, cols = face_roi.shape
    M = cv2.getRotationMatrix2D((cols/2, rows/2), 5, 1)
    samples.append(cv2.warpAffine(face_roi, M, (cols, rows)))

    # 4. Slightly rotated (-5 degrees)
    M = cv2.getRotationMatrix2D((cols/2, rows/2), -5, 1)
    samples.append(cv2.warpAffine(face_roi, M, (cols, rows)))

    # 5. Brightness +20%
    samples.append(cv2.convertScaleAbs(face_roi, alpha=1.2, beta=0))

    # 6. Brightness -20%
    samples.append(cv2.convertScaleAbs(face_roi, alpha=0.8, beta=0))
    
    return samples

def train():
    """
    Train the model using master photos from storage/app/public/faces/user_{id}.png
    """
    faces_dir = os.path.join(STORAGE_PATH, 'faces')
    if not os.path.exists(faces_dir):
        print(json.dumps({"success": False, "message": "Faces directory does not exist."}))
        return

    face_samples = []
    ids = []

    # Use CLAHE (Contrast Limited Adaptive Histogram Equalization) for better local contrast
    clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8,8))

    for filename in os.listdir(faces_dir):
        if filename.startswith('user_') and filename.endswith('.png'):
            try:
                user_id = int(filename.split('_')[1].split('.')[0])
                img_path = os.path.join(faces_dir, filename)
                
                # Read image and convert to grayscale
                img = cv2.imread(img_path)
                if img is None:
                    continue
                gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
                
                # Preprocess with CLAHE
                gray = clahe.apply(gray)
                
                # Detect faces
                detected_faces = face_cascade.detectMultiScale(
                    gray, 
                    scaleFactor=1.1, 
                    minNeighbors=5, 
                    minSize=(60, 60)
                )
                
                if len(detected_faces) == 0:
                    # Fallback: Use the entire image as the face sample
                    face_roi = cv2.resize(gray, (200, 200))
                    for sample in get_augmented_samples(face_roi):
                        face_samples.append(sample)
                        ids.append(user_id)
                else:
                    for (x, y, w, h) in detected_faces:
                        face_roi = cv2.resize(gray[y:y+h, x:x+w], (200, 200))
                        for sample in get_augmented_samples(face_roi):
                            face_samples.append(sample)
                            ids.append(user_id)

            except Exception as e:
                continue

    if len(face_samples) == 0:
        print(json.dumps({"success": False, "message": "No face samples found for training."}))
        return

    recognizer.train(face_samples, np.array(ids))
    recognizer.write(os.path.join(MODEL_DIR, 'trainer.yml'))
    print(json.dumps({"success": True, "message": f"Successfully trained model with {len(set(ids))} users and {len(face_samples)} samples."}))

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
    CONFIDENCE_THRESHOLD = float(os.environ.get('FACE_THRESHOLD', 120.0))
    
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

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"success": False, "message": "Usage: python recognizer.py [train|verify] [args...]"}))
        sys.exit(1)

    mode = sys.argv[1]
    if mode == "train":
        train()
    elif mode == "verify":
        if len(sys.argv) < 4:
            print(json.dumps({"success": False, "message": "Usage: python recognizer.py verify [user_id] [image_path]"}))
        else:
            verify(sys.argv[2], sys.argv[3])
    else:
        print(json.dumps({"success": False, "message": "Unknown mode"}))
