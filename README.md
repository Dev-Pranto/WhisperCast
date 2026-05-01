# 🎙️ WhisperCast: AI-Powered Audio Transcription & RAG Platform

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com/)
[![Python](https://img.shields.io/badge/Python-FastAPI-3776AB?style=for-the-badge&logo=python)](https://fastapi.tiangolo.com/)
[![Groq](https://img.shields.io/badge/Groq-Llama_3.1-F55036?style=for-the-badge)](https://groq.com/)
[![WebSockets](https://img.shields.io/badge/Laravel_Reverb-Real--Time-000000?style=for-the-badge)](#)

> **Watch the Demo:** [Click here to watch the full technical breakdown and demo on YouTube](YOUR_YOUTUBE_LINK_HERE)

WhisperCast is a full-stack, microservice-based SaaS platform that allows users to upload large audio files, transcribes them using OpenAI's Whisper model, and provides an interactive, hallucination-free AI chat interface using Retrieval-Augmented Generation (RAG). 

## 📸 Application Previews

![Home Page](docs/images/Home.png)
*Figure 1: The WhisperCast landing page and platform overview.*

![Pricing Page](docs/images/Pricing.png)
*Figure 2: SaaS subscription and credit billing structure.*

![Dashboard Screenshot](docs/images/Dashboard.png)
*Figure 3: The user dashboard with live job tracking and file management.*

![RAG Chat Interface](docs/images/Rag_example.png)
*Figure 4: The interactive RAG chatbot querying a generated audio transcript.*


## 🚀 Key Technical Features

* **Microservice Architecture:** Decoupled the web frontend from heavy machine learning workloads. The main app runs on **PHP/Laravel**, while the AI inference engine runs on a separate **Python/FastAPI** server.
* **Asynchronous Processing:** Engineered a database-driven background queue system to handle large audio file processing (up to 50MB) without blocking the main HTTP threads.
* **Real-Time Event Broadcasting:** Integrated **Laravel Reverb** (WebSockets) to push live transcription progress and completion events directly to the client's DOM.
* **Zero-Shot RAG Pipeline:** Utilized **Groq's Llama 3.1 API** with strict system prompting to allow users to chat with their transcripts. The AI is securely grounded entirely in the uploaded document to prevent hallucination.
* **Intelligent Diarization:** Leveraged LLM context windows to automatically detect and format speaker dialogues (Person 1 / Person 2) for clean PDF exports.

## 🏗️ System Architecture

1. **Client Layer:** Blade Templates, Tailwind CSS, Alpine.js (for WebSocket listening).
2. **Web Server:** Laravel 11 handling Auth, Routing, Billing logic, and API requests.
3. **Queue Worker:** Laravel Queue daemon processing the `ProcessAudioTranscription` jobs.
4. **AI Microservice:** Python FastAPI receiving audio streams and returning parsed JSON.
5. **Database:** SQLite/PostgreSQL managing user states, credits, and job progress.

## 💻 Local Setup & Installation

Because this is a monorepo containing two separate services, you will need to start both environments.

### Prerequisites
* PHP 8.2+ and Composer
* Python 3.10+
* A free [Groq API Key](https://console.groq.com/)

### Part 1: The Laravel Web App
```bash
# 1. Clone the repository
git clone https://github.com/dev-pranto/WhisperCast.git
cd WhisperCast

# 2. Install PHP Dependencies
composer install

# 3. Setup Environment
cp .env.example .env
php artisan key:generate

# Add your Groq API key to the bottom of the .env file
# GROQ_API_KEY=your_key_here

# 4. Migrate the Database
php artisan migrate

# 5. Start the Application (Requires 3 terminals)
php artisan serve          # Terminal 1: Starts the web server
php artisan queue:work     # Terminal 2: Starts the background worker
php artisan reverb:start   # Terminal 3: Starts the WebSocket server
```

### Part 2: The Python AI Service
```bash
# 1. Navigate to the AI service directory
cd ai-service

# 2. Install Python Dependencies
python -m venv venv
.\venv\Scripts\activate  # Windows
# source venv/bin/activate # Linux/Mac

pip install fastapi uvicorn openai

# 3. Setup Environment
cp .env.example .env

# Add your Groq API key to .env
# GROQ_API_KEY=your_key_here

# 4. Run the Server
uvicorn main:app --reload --host [IP_ADDRESS] --port 8001
```

## 📝 Usage Walkthrough

1.  **Register & Login:** Create an account on the Laravel dashboard.
2.  **Upload Audio:** Navigate to the dashboard and upload an audio file (MP3, WAV, etc.).
3.  **Monitor Progress:** Watch the WebSocket status indicator update live as it uploads and transcribes.
4.  **Chat with AI:** Once complete, click "Chat" to open the RAG interface and ask questions about your transcript.

## 📂 Project Structure

```
whispercast/
├── app/             # Laravel Application Code
│   ├── Http/       # Controllers & Request Handlers
│   ├── Jobs/       # Background Job Processors (Queue)
│   └── Broadcasting/ # Laravel Reverb WebSocket Events
├── ai-service/      # Python FastAPI Microservice
│   ├── main.py     # AI API Endpoints & LLM Logic
│   ├── .env        # Environment Variables (Local Only)
│   └── requirements.txt
├── bootstrap/       # Laravel Bootstrap Logic
├── database/        # Migrations & Seeders
└── routes/          # Laravel Route Definitions
```

## 🔧 Configuration

Ensure the `.env` file in the root `whispercast/` directory contains the following:

```env
# API Configuration
GROQ_API_KEY=gsk_...

# Database Configuration
DB_CONNECTION=sqlite
DB_DATABASE=./database/whispercast.sqlite

# Queues
QUEUE_CONNECTION=database
```

## 🤝 Contributing

Pull requests are welcome! This is an open-source project built for learning and showcasing AI-PHP integration.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

### 🔐 Security Considerations

Implemented strict Eloquent ORM ownership checks to prevent Insecure Direct Object Reference (IDOR) attacks.

Deployed MIME-type validation to ensure safe file uploads, preventing standard extension spoofing.

Protected against Mass Assignment vulnerabilities across all database models.


Built by SK HAMIM ISHTHIAQUE PRANTO.