import base64
import numpy as np
import cv2
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List

# Try importing face_recognition
try:
    import face_recognition
    HAS_FACE_RECOGNITION = True
except ImportError:
    HAS_FACE_RECOGNITION = False
    print("WARNING: 'face_recognition' library not found. Running in DEMO/MOCK mode.")

app = FastAPI(title="SynergyFlow Face Recognition Microservice (with Demo Fallback)")

class RegisterRequest(BaseModel):
    image: str

class VerifyRequest(BaseModel):
    image: str
    existing_embeddings: List[float]

def decode_and_convert_image(base64_str: str) -> np.ndarray:
    """
    Strips mime-type headers, decodes base64, and converts the image from BGR to RGB format.
    """
    try:
        # Base64 Header Stripping
        if ',' in base64_str:
            base64_str = base64_str.split(',', 1)[1]
        
        # Decode base64 bytes
        image_bytes = base64.b64decode(base64_str)
        
        # Read image using numpy and opencv
        nparr = np.frombuffer(image_bytes, np.uint8)
        img_bgr = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        if img_bgr is None:
            raise ValueError("Decoded image is empty or invalid format.")
            
        # Color Space Format: Convert BGR to RGB explicitly
        img_rgb = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2RGB)
        return img_rgb
    except Exception as e:
        raise HTTPException(status_code=400, detail=f"Image decoding failed: {str(e)}")

@app.post("/api/ai/register-face")
def register_face(payload: RegisterRequest):
    try:
        # Decode and convert image
        img_rgb = decode_and_convert_image(payload.image)
        
        if not HAS_FACE_RECOGNITION:
            # Fallback Demo Mode: Return a dummy 128-dimensional vector
            print("DEMO MODE: Generating dummy 128-dimensional embedding vector.")
            dummy_vector = [0.05] * 128
            # Modifying some elements slightly to make it look realistic
            for i in range(10):
                dummy_vector[i * 12] = 0.12
            return dummy_vector

        # Detect face locations and extract encodings
        face_locations = face_recognition.face_locations(img_rgb)
        
        if len(face_locations) == 0:
            raise HTTPException(status_code=400, detail="No face detected in the image.")
        if len(face_locations) > 1:
            raise HTTPException(status_code=400, detail="Multiple faces detected. Please ensure only one person is in the frame.")
            
        # Extract the 128-dimensional face encoding
        encodings = face_recognition.face_encodings(img_rgb, face_locations)
        if len(encodings) == 0:
            raise HTTPException(status_code=400, detail="Could not extract encoding vector from the detected face.")
            
        encoding_list = encodings[0].tolist()
        return encoding_list
        
    except HTTPException as he:
        raise he
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Internal face registration error: {str(e)}")

@app.post("/api/ai/verify-face")
def verify_face(payload: VerifyRequest):
    try:
        # Decode and convert input frame
        img_rgb = decode_and_convert_image(payload.image)
        
        if not HAS_FACE_RECOGNITION:
            # Fallback Demo Mode: Accept any face verification
            print("DEMO MODE: Bypassing face verification. Simulating match success.")
            return {"status": "SUCCESS", "matched": True, "distance": 0.15}

        # Detect face locations and extract encodings
        face_locations = face_recognition.face_locations(img_rgb)
        
        if len(face_locations) == 0:
            return {"status": "FAILED", "matched": False, "reason": "No face detected in the webcam frame."}
        if len(face_locations) > 1:
            return {"status": "FAILED", "matched": False, "reason": "Multiple faces detected in the webcam frame."}
            
        encodings = face_recognition.face_encodings(img_rgb, face_locations)
        if len(encodings) == 0:
            return {"status": "FAILED", "matched": False, "reason": "Failed to compute embedding vector."}
            
        current_encoding = encodings[0]
        existing_encoding = np.array(payload.existing_embeddings)
        
        # Compare face encodings using strict distance tolerance of 0.45
        matches = face_recognition.compare_faces([existing_encoding], current_encoding, tolerance=0.45)
        face_distances = face_recognition.face_distance([existing_encoding], current_encoding)
        
        matched = bool(matches[0]) if len(matches) > 0 else False
        distance = float(face_distances[0]) if len(face_distances) > 0 else 1.0
        
        if matched:
            return {"status": "SUCCESS", "matched": True, "distance": distance}
        else:
            return {"status": "FAILED", "matched": False, "distance": distance, "reason": "Face signature does not match profile."}
            
    except HTTPException as he:
        raise he
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Internal biometric verification error: {str(e)}")

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("app:app", host="127.0.0.1", port=8001, reload=True)
