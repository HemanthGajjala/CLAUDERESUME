@extends('layouts.app')

@section('title', 'Start Interview - AI Resume Interview')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center">
    <div class="max-w-lg w-full mx-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">AI Video Interview</h1>
            <p class="text-purple-200">{{ $setting->job_title ?? 'Job Interview' }} {{ $setting->company_name ? '@ ' . $setting->company_name : '' }}</p>
        </div>

        <div class="card p-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Before we begin</h2>

            <!-- Permissions Check -->
            <div class="space-y-4 mb-8">
                <div class="flex items-center p-4 bg-gray-50 rounded-lg" id="cameraCheck">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Camera Access</p>
                        <p class="text-sm text-gray-500">Required for video interview</p>
                    </div>
                    <span class="status-badge text-gray-500">Pending</span>
                </div>

                <div class="flex items-center p-4 bg-gray-50 rounded-lg" id="micCheck">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Microphone Access</p>
                        <p class="text-sm text-gray-500">Required for voice interaction</p>
                    </div>
                    <span class="status-badge text-gray-500">Pending</span>
                </div>

                <div class="flex items-center p-4 bg-gray-50 rounded-lg" id="screenCheck">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">Screen Sharing</p>
                        <p class="text-sm text-gray-500">Optional - for technical demonstrations</p>
                    </div>
                    <span class="status-badge text-gray-500">Optional</span>
                </div>
            </div>

            <!-- Candidate Info -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Your Name (Optional)</label>
                <input type="text" id="candidateName" placeholder="Enter your name"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email (Optional)</label>
                <input type="email" id="candidateEmail" placeholder="Enter your email"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <button id="requestPermissions" onclick="requestPermissions()"
                    class="w-full py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium mb-4">
                Grant Permissions & Start
            </button>

            <p class="text-center text-sm text-gray-500">
                By starting, you agree to being recorded for interview purposes.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cameraStream = null;
    let micGranted = false;
    let cameraGranted = false;

    async function requestPermissions() {
        const btn = document.getElementById('requestPermissions');
        btn.disabled = true;
        btn.textContent = 'Requesting permissions...';

        try {
            // Request camera and microphone
            const stream = await navigator.mediaDevices.getUserMedia({
                video: true,
                audio: true
            });

            cameraStream = stream;
            cameraGranted = true;
            micGranted = true;

            // Update UI
            updatePermissionStatus('cameraCheck', true);
            updatePermissionStatus('micCheck', true);

            // Start interview
            await startInterview();

        } catch (error) {
            console.error('Permission error:', error);

            // Try audio only
            try {
                const audioStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                cameraStream = audioStream;
                micGranted = true;
                updatePermissionStatus('micCheck', true);
                updatePermissionStatus('cameraCheck', false, 'Denied');

                await startInterview();
            } catch (audioError) {
                alert('Microphone access is required for the interview. Please grant permission and try again.');
                btn.disabled = false;
                btn.textContent = 'Grant Permissions & Start';
            }
        }
    }

    function updatePermissionStatus(elementId, granted, text = null) {
        const element = document.getElementById(elementId);
        const badge = element.querySelector('.status-badge');
        const icon = element.querySelector('.w-10');

        if (granted) {
            badge.textContent = 'Granted';
            badge.classList.remove('text-gray-500');
            badge.classList.add('text-green-600');
            icon.classList.remove('bg-gray-200');
            icon.classList.add('bg-green-100');
            icon.querySelector('svg').classList.remove('text-gray-500');
            icon.querySelector('svg').classList.add('text-green-600');
        } else {
            badge.textContent = text || 'Denied';
            badge.classList.remove('text-gray-500');
            badge.classList.add('text-red-500');
        }
    }

    async function startInterview() {
        const name = document.getElementById('candidateName').value;
        const email = document.getElementById('candidateEmail').value;

        try {
            const response = await fetch('{{ route("interview.begin", ["code" => $setting->session_code]) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    candidate_name: name,
                    candidate_email: email
                })
            });

            const data = await response.json();

            if (data.success) {
                // Store stream for next page
                sessionStorage.setItem('hasCamera', cameraGranted);
                sessionStorage.setItem('hasMic', micGranted);

                // Redirect to interview room
                window.location.href = `/interview/{{ $setting->session_code }}/room/${data.interview_id}`;
            } else {
                alert('Failed to start interview: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            alert('Error starting interview: ' + error.message);
        }
    }
</script>
@endpush
