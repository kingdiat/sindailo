from fastapi import FastAPI, WebSocket
import numpy as np

app = FastAPI()

def predict_tone(audio_float32, sample_rate=16000):
    """
    audio_float32: numpy array, range -1.0 ~ 1.0
    這裡放你的特徵萃取與模型預測
    """
    # features = extract_features(audio_float32, sample_rate)
    # tone = model.predict([features])[0]
    tone = "tone_1"   # 範例
    return tone


@app.websocket("/ws/audio")
async def audio_ws(websocket: WebSocket):
    await websocket.accept()

    while True:
        data = await websocket.receive_bytes()

        audio = np.frombuffer(data, dtype=np.float32)

        tone = predict_tone(audio, sample_rate=16000)

        await websocket.send_json({
            "tone": tone
        })

