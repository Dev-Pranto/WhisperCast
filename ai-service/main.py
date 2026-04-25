from fastapi import FastAPI, UploadFile, File, HTTPException
import tempfile
import os
from transformers import pipeline
from groq import Groq
from dotenv import load_dotenv

# Load the API key from the .env file
load_dotenv()

app = FastAPI(title="WhisperCast AI Engine")

print("Loading Whisper model...")
transcriber = pipeline("automatic-speech-recognition", model="openai/whisper-tiny")
print("Model loaded successfully!")

# Initialize the Groq client
groq_client = Groq(api_key=os.environ.get("GROQ_API_KEY"))

@app.post("/transcribe")
async def transcribe_audio(audio_file: UploadFile = File(...)):
    try:
        with tempfile.NamedTemporaryFile(delete=False, suffix=".wav") as temp_audio:
            temp_audio.write(await audio_file.read())
            temp_audio_path = temp_audio.name
            
        # 1. Transcribe the audio locally
        result = transcriber(
            temp_audio_path,
            chunk_length_s=30,
            return_timestamps=True
        )
        raw_text = result["text"]
        
        os.remove(temp_audio_path)
        
        # 2. Send the text to Groq for instant analysis!
        print("Audio transcribed! Sending to Groq for analysis...")
        chat_completion = groq_client.chat.completions.create(
            messages=[
                {
                    "role": "system",
                    "content": "You are an expert executive assistant. Provide a brief 3-bullet point summary of the following transcript, followed by a 'Key Action Items' list if any tasks or ideas are mentioned. Keep it clean and use markdown formatting."
                },
                {
                    "role": "user",
                    "content": raw_text
                }
            ],
            model="llama-3.1-8b-instant",
            temperature=0.5,
        )
        
        summary_text = chat_completion.choices[0].message.content
        
        # 3. Return BOTH the full text and the summary to Laravel
        return {
            "text": raw_text, 
            "summary": summary_text,
            "status": "success"
        }
        
    except Exception as e:
        if 'temp_audio_path' in locals() and os.path.exists(temp_audio_path):
            os.remove(temp_audio_path)
        raise HTTPException(status_code=500, detail=str(e))