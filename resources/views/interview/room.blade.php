@extends('layouts.app')

@section('title', 'AI Video Interview')

@push('styles')
<style>
    .interview-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        height: 100vh;
        background: #0f172a;
    }
    .sidebar {
        background: white;
        border-right: 1px solid #e5e7eb;
        display: flex;
        flex-direction: column;
    }
    .main-area {
        display: flex;
        flex-direction: column;
    }
    .video-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    }
    .message-bubble {
        background: #f8fafc;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 12px;
        border-left: 3px solid transparent;
    }
    .message-bubble.ai {
        border-left-color: #8b5cf6;
    }
    .message-bubble.user {
        border-left-color: #3b82f6;
    }
    .ai-orb-container {
        position: relative;
    }
    .ai-orb {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #c084fc, #8b5cf6, #6366f1);
        box-shadow: 0 0 80px rgba(139, 92, 246, 0.4);
        transition: all 0.3s;
    }
    .ai-orb.listening {
        animation: pulse-listening 0.8s ease-in-out infinite;
        box-shadow: 0 0 100px rgba(139, 92, 246, 0.6);
    }
    .ai-orb.speaking {
        animation: pulse-speaking 0.4s ease-in-out infinite;
    }
    @keyframes pulse-listening {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }
    @keyframes pulse-speaking {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .video-preview {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 12px;
        overflow: hidden;
    }
    .video-preview video {
        width: 100%;
        height: auto;
        display: block;
    }
    .status-bar {
        display: flex;
        align-items: center;
        padding: 16px 24px;
        background: rgba(255,255,255,0.05);
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    .status-indicator {
        display: flex;
        align-items: center;
        margin-right: 24px;
        color: #94a3b8;
        font-size: 14px;
    }
    .status-indicator .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 8px;
    }
    .status-indicator .dot.active {
        background: #22c55e;
    }
    .status-indicator .dot.inactive {
        background: #ef4444;
    }
    .recording-badge {
        display: flex;
        align-items: center;
        color: #ef4444;
        font-size: 14px;
    }
    .recording-badge .dot {
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        margin-right: 8px;
        animation: blink 1s infinite;
    }
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
</style>
@endpush

@section('content')
<div class="interview-container">
    <!-- Sidebar - Conversation History -->
    <div class="sidebar">
        <div class="p-4 border-b">
            <h2 class="font-bold text-gray-900">Conversation History</h2>
            <p class="text-sm text-gray-500">Interview transcript</p>
        </div>
        <div class="flex-1 overflow-y-auto p-4" id="conversationHistory">
            <!-- Messages will be inserted here -->
        </div>
    </div>

    <!-- Main Interview Area -->
    <div class="main-area">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-xl font-semibold text-white">AI Video Interview</h1>
            <div class="recording-badge">
                <span class="dot"></span>
                Recording
            </div>
        </div>

        <!-- Video Area -->
        <div class="video-area">
            <!-- AI Orb -->
            <div class="ai-orb-container text-center">
                <div class="ai-orb" id="aiOrb"></div>
                <p class="text-white mt-6 text-lg" id="statusText">AI is listening...</p>
                <p class="text-gray-400 text-sm mt-1" id="statusSubtext">Speak your answer clearly</p>
            </div>

            <!-- Video Preview -->
            <div class="video-preview" id="videoPreview">
                <video id="localVideo" autoplay muted playsinline></video>
                <div class="p-3 text-center text-white text-sm bg-black bg-opacity-50">
                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Your video will appear here
                </div>
            </div>

            <!-- Controls -->
            <div class="absolute bottom-24 left-1/2 transform -translate-x-1/2 flex gap-4">
                <button id="micBtn" onclick="toggleMic()" class="w-14 h-14 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-full flex items-center justify-center text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                    </svg>
                </button>
                <button id="cameraBtn" onclick="toggleCamera()" class="w-14 h-14 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-full flex items-center justify-center text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button id="screenBtn" onclick="toggleScreenShare()" class="w-14 h-14 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-full flex items-center justify-center text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button onclick="endInterview()" class="w-14 h-14 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Status Bar -->
        <div class="status-bar">
            <div class="status-indicator">
                <span class="dot" id="screenDot"></span>
                Screen sharing <span id="screenStatus" class="ml-1">inactive</span>
            </div>
            <div class="status-indicator">
                <span class="dot" id="cameraDot"></span>
                Camera <span id="cameraStatus" class="ml-1">inactive</span>
            </div>
            <div class="flex-1"></div>
            <div class="text-gray-400 text-sm">
                Duration: <span id="duration">0:00</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const interviewId = {{ $interview->id }};
    const sessionCode = '{{ $setting->session_code }}';

    let mediaStream = null;
    let screenStream = null;
    let recognition = null;
    let synthesis = window.speechSynthesis;
    let isListening = false;
    let isSpeaking = false;
    let micEnabled = true;
    let cameraEnabled = true;
    let screenEnabled = false;
    let durationSeconds = 0;
    let durationInterval = null;

    // Initialize
    document.addEventListener('DOMContentLoaded', async function() {
        await initMedia();
        initSpeechRecognition();
        startDurationTimer();
        await getFirstQuestion();
    });

    async function initMedia() {
        try {
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: true,
                audio: true
            });

            document.getElementById('localVideo').srcObject = mediaStream;
            updateCameraStatus(true);
            updateMicStatus(true);
        } catch (error) {
            console.error('Media error:', error);
            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                updateMicStatus(true);
            } catch (e) {
                console.error('Audio error:', e);
            }
        }
    }

    function initSpeechRecognition() {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            console.error('Speech recognition not supported');
            return;
        }

        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.lang = 'en-US';

        let finalTranscript = '';
        let silenceTimeout = null;

        recognition.onresult = function(event) {
            let interimTranscript = '';

            for (let i = event.resultIndex; i < event.results.length; i++) {
                if (event.results[i].isFinal) {
                    finalTranscript += event.results[i][0].transcript + ' ';
                } else {
                    interimTranscript += event.results[i][0].transcript;
                }
            }

            // Reset silence timeout
            if (silenceTimeout) clearTimeout(silenceTimeout);

            // If we have final transcript, wait for silence then send
            if (finalTranscript.trim()) {
                silenceTimeout = setTimeout(() => {
                    if (finalTranscript.trim() && !isSpeaking) {
                        sendMessage(finalTranscript.trim());
                        finalTranscript = '';
                    }
                }, 2000); // 2 second silence = end of response
            }
        };

        recognition.onerror = function(event) {
            console.error('Speech recognition error:', event.error);
            if (event.error !== 'no-speech') {
                setTimeout(startListening, 1000);
            }
        };

        recognition.onend = function() {
            if (isListening && !isSpeaking) {
                startListening();
            }
        };
    }

    function startListening() {
        if (recognition && !isSpeaking && micEnabled) {
            isListening = true;
            try {
                recognition.start();
                updateOrbState('listening');
            } catch (e) {
                console.error('Start listening error:', e);
            }
        }
    }

    function stopListening() {
        isListening = false;
        if (recognition) {
            try {
                recognition.stop();
            } catch (e) {}
        }
    }

    function updateOrbState(state) {
        const orb = document.getElementById('aiOrb');
        const statusText = document.getElementById('statusText');
        const statusSubtext = document.getElementById('statusSubtext');

        orb.classList.remove('listening', 'speaking');

        switch(state) {
            case 'listening':
                orb.classList.add('listening');
                statusText.textContent = 'AI is listening...';
                statusSubtext.textContent = 'Speak your answer clearly';
                break;
            case 'speaking':
                orb.classList.add('speaking');
                statusText.textContent = 'AI is speaking...';
                statusSubtext.textContent = 'Please wait';
                break;
            case 'processing':
                statusText.textContent = 'Processing...';
                statusSubtext.textContent = 'Thinking about your response';
                break;
        }
    }

    async function getFirstQuestion() {
        updateOrbState('processing');

        try {
            const response = await fetch(`/interview/${sessionCode}/${interviewId}/first-question`, {
                headers: { 'X-CSRF-TOKEN': window.csrfToken }
            });

            const data = await response.json();

            if (data.success) {
                addMessage('ai', data.message);
                speakText(data.message);
            }
        } catch (error) {
            console.error('Error getting first question:', error);
        }
    }

    async function sendMessage(text) {
        stopListening();
        addMessage('user', text);
        updateOrbState('processing');

        try {
            const response = await fetch(`/interview/${sessionCode}/${interviewId}/message`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({ message: text })
            });

            const data = await response.json();

            if (data.success) {
                addMessage('ai', data.message);
                speakText(data.message);
            }
        } catch (error) {
            console.error('Error sending message:', error);
            startListening();
        }
    }

    function speakText(text) {
        isSpeaking = true;
        stopListening();
        updateOrbState('speaking');

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.rate = 0.9;
        utterance.pitch = 1;

        // Select a good voice
        const voices = synthesis.getVoices();
        const preferredVoice = voices.find(v => v.name.includes('Google') || v.name.includes('Samantha')) || voices[0];
        if (preferredVoice) utterance.voice = preferredVoice;

        utterance.onend = function() {
            isSpeaking = false;
            startListening();
        };

        utterance.onerror = function() {
            isSpeaking = false;
            startListening();
        };

        synthesis.speak(utterance);
    }

    function addMessage(role, content) {
        const container = document.getElementById('conversationHistory');
        const time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

        const div = document.createElement('div');
        div.className = `message-bubble ${role}`;
        div.innerHTML = `
            <div class="flex justify-between items-center mb-1">
                <span class="font-medium text-sm ${role === 'ai' ? 'text-purple-600' : 'text-blue-600'}">
                    ${role === 'ai' ? 'AI INTERVIEWER' : 'YOU'}
                </span>
                <span class="text-xs text-gray-400">${time}</span>
            </div>
            <p class="text-gray-700 text-sm">${content}</p>
        `;

        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    function startDurationTimer() {
        durationInterval = setInterval(() => {
            durationSeconds++;
            const mins = Math.floor(durationSeconds / 60);
            const secs = durationSeconds % 60;
            document.getElementById('duration').textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
        }, 1000);
    }

    function toggleMic() {
        if (mediaStream) {
            const audioTrack = mediaStream.getAudioTracks()[0];
            if (audioTrack) {
                micEnabled = !micEnabled;
                audioTrack.enabled = micEnabled;
                updateMicStatus(micEnabled);

                if (micEnabled) {
                    startListening();
                } else {
                    stopListening();
                }
            }
        }
    }

    function toggleCamera() {
        if (mediaStream) {
            const videoTrack = mediaStream.getVideoTracks()[0];
            if (videoTrack) {
                cameraEnabled = !cameraEnabled;
                videoTrack.enabled = cameraEnabled;
                updateCameraStatus(cameraEnabled);
            }
        }
    }

    async function toggleScreenShare() {
        if (screenEnabled) {
            if (screenStream) {
                screenStream.getTracks().forEach(track => track.stop());
                screenStream = null;
            }
            screenEnabled = false;
            updateScreenStatus(false);
        } else {
            try {
                screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
                screenEnabled = true;
                updateScreenStatus(true);

                screenStream.getVideoTracks()[0].onended = () => {
                    screenEnabled = false;
                    updateScreenStatus(false);
                };
            } catch (error) {
                console.error('Screen share error:', error);
            }
        }
    }

    function updateMicStatus(active) {
        const btn = document.getElementById('micBtn');
        btn.classList.toggle('bg-red-500', !active);
        btn.classList.toggle('bg-opacity-100', !active);
    }

    function updateCameraStatus(active) {
        document.getElementById('cameraDot').classList.toggle('active', active);
        document.getElementById('cameraDot').classList.toggle('inactive', !active);
        document.getElementById('cameraStatus').textContent = active ? 'active' : 'inactive';
    }

    function updateScreenStatus(active) {
        document.getElementById('screenDot').classList.toggle('active', active);
        document.getElementById('screenDot').classList.toggle('inactive', !active);
        document.getElementById('screenStatus').textContent = active ? 'active' : 'inactive';
    }

    async function endInterview() {
        if (!confirm('Are you sure you want to end the interview?')) return;

        clearInterval(durationInterval);
        stopListening();
        synthesis.cancel();

        try {
            const response = await fetch(`/interview/${sessionCode}/${interviewId}/end`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                }
            });

            const data = await response.json();

            if (data.success) {
                alert('Interview completed! Thank you for your time.');
                window.location.href = '/';
            }
        } catch (error) {
            console.error('Error ending interview:', error);
            window.location.href = '/';
        }
    }

    // Handle page unload
    window.addEventListener('beforeunload', function(e) {
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
        }
        if (screenStream) {
            screenStream.getTracks().forEach(track => track.stop());
        }
    });
</script>
@endpush
