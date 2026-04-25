<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>WhisperCast Transcript</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            font-size: 14px;
        }

        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }

        .meta-data {
            color: #6b7280;
            font-size: 12px;
            margin-top: 5px;
        }

        .section-title {
            color: #4c1d95;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .summary-box {
            background-color: #f5f3ff;
            padding: 15px;
            border-left: 4px solid #7c3aed;
            margin-bottom: 30px;
        }

        .transcript-text {
            white-space: pre-wrap;
            color: #374151;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="logo">WhisperCast</h1>
        <div class="meta-data">
            <strong>File:</strong> {{ $job->mediaFile->filename }}<br>
            <strong>Date Processed:</strong> {{ $job->created_at->format('F j, Y - g:i A') }}<br>
        </div>
    </div>

    @if($job->summary)
        <div class="section-title">AI Executive Summary</div>
        <div class="summary-box">
            <div class="transcript-text">{{ $job->summary }}</div>
        </div>
    @endif

    <div class="section-title">Full Transcription</div>
    <div class="transcript-content">
        <h3>Diarized Transcript</h3>

        <p>{!! nl2br(e($diarizedText)) !!}</p>
    </div>
    <div class="footer">
        Generated securely by WhisperCast AI.
    </div>

</body>

</html>