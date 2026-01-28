@extends('layouts.app')

@section('title', 'Interview Results - AI Resume Interview')

@push('styles')
<style>
    .score-ring {
        width: 140px;
        height: 140px;
        position: relative;
    }
    .score-ring svg {
        transform: rotate(-90deg);
    }
    .score-ring .progress {
        stroke-dasharray: 377;
        stroke-dashoffset: calc(377 - (377 * var(--progress)) / 100);
        transition: stroke-dashoffset 1s ease;
    }
    .score-value {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 700;
        color: #22c55e;
    }
    .metric-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-radius: 12px;
        padding: 20px;
    }
    .metric-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #0ea5e9;
    }
    .keyword-tag {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        font-size: 0.875rem;
        color: #374151;
        margin: 4px;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('admin.dashboard', ['code' => $setting->session_code]) }}" class="text-purple-600 hover:text-purple-700 flex items-center text-sm mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Dashboard
                </a>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 text-purple-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Resume Matcher AI Analysis
                </h1>
            </div>
        </div>

        <!-- Overall Match Score -->
        <div class="card p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                        <span class="w-1 h-6 bg-green-500 rounded mr-3"></span>
                        Overall Match Score
                    </h2>
                </div>
                <div class="text-4xl font-bold text-green-500">{{ $interview->overall_score ?? 0 }}%</div>
            </div>

            <div class="flex justify-center py-8">
                <div class="score-ring" style="--progress: {{ $interview->overall_score ?? 0 }}">
                    <svg width="140" height="140">
                        <circle cx="70" cy="70" r="60" fill="none" stroke="#e5e7eb" stroke-width="12"/>
                        <circle cx="70" cy="70" r="60" fill="none" stroke="#22c55e" stroke-width="12"
                                class="progress" stroke-linecap="round"/>
                    </svg>
                    <div class="score-value">{{ $interview->overall_score ?? 0 }}%</div>
                </div>
            </div>
        </div>

        <!-- AI-Generated Pitch -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-purple-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                AI-Generated Pitch
            </h2>
            <p class="text-gray-700">
                {{ $interview->ai_pitch ?? 'Analysis not yet available. Complete the interview to see the AI-generated pitch.' }}
            </p>
        </div>

        <!-- Key Strengths -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Key Strengths
            </h2>
            @if(!empty($interview->key_strengths))
                <ul class="space-y-3">
                    @foreach($interview->key_strengths as $strength)
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">{{ $strength }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No strengths identified yet.</p>
            @endif
        </div>

        <!-- Potential Gaps -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                Potential Gaps
            </h2>
            @if(!empty($interview->potential_gaps))
                <ul class="space-y-3">
                    @foreach($interview->potential_gaps as $gap)
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-orange-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">{{ $gap }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No gaps identified.</p>
            @endif
        </div>

        <!-- Missing Keywords -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                Missing Keywords
            </h2>
            @if(!empty($interview->missing_keywords))
                <div class="flex flex-wrap -m-1">
                    @foreach($interview->missing_keywords as $keyword)
                        <span class="keyword-tag">{{ $keyword }}</span>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No missing keywords identified.</p>
            @endif
        </div>

        <!-- Quantifiable Metrics -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                Quantifiable Metrics
            </h2>
            @php
                $metrics = $interview->quantifiable_metrics ?? [];
            @endphp
            <div class="grid md:grid-cols-2 gap-4">
                <div class="metric-card">
                    <p class="text-sm text-gray-600 mb-1">Team Size Led</p>
                    <p class="metric-value">{{ $metrics['team_size']['value'] ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $metrics['team_size']['unit'] ?? 'people' }}</p>
                </div>
                <div class="metric-card">
                    <p class="text-sm text-gray-600 mb-1">System Performance</p>
                    <p class="metric-value">{{ $metrics['performance']['value'] ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $metrics['performance']['unit'] ?? 'improvement' }}</p>
                </div>
                <div class="metric-card">
                    <p class="text-sm text-gray-600 mb-1">Cost Reduction</p>
                    <p class="metric-value">{{ $metrics['cost_reduction']['value'] ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $metrics['cost_reduction']['unit'] ?? 'annually' }}</p>
                </div>
                <div class="metric-card">
                    <p class="text-sm text-gray-600 mb-1">Projects Delivered</p>
                    <p class="metric-value">{{ $metrics['projects']['value'] ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $metrics['projects']['unit'] ?? 'on time' }}</p>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Notes ({{ count($interview->notes ?? []) }})
            </h2>

            <div id="notesList" class="space-y-3 mb-4">
                @forelse($interview->notes ?? [] as $note)
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-700">{{ $note['content'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($note['created_at'])->format('M d, Y h:i A') }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No notes added yet. Click "Add Notes" to add your first note.</p>
                @endforelse
            </div>

            <form onsubmit="addNote(event)" class="flex gap-2">
                <input type="text" id="noteInput" placeholder="Add a note..."
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    Add Notes
                </button>
            </form>
        </div>

        <!-- Screening Questions -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Screening Questions</h2>
            @php
                $screening = $interview->screening_answers ?? ['accepted' => 3, 'total' => 3];
            @endphp
            <div class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                {{ $screening['accepted'] ?? count($interview->messages ?? []) }}/{{ $screening['total'] ?? count($interview->messages ?? []) }} accepted
            </div>
        </div>

        <!-- Interview Transcript -->
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Interview Transcript</h2>
            <div class="space-y-4 max-h-96 overflow-y-auto">
                @forelse($interview->messages as $message)
                    <div class="flex {{ $message->role === 'ai' ? '' : 'justify-end' }}">
                        <div class="max-w-[80%] {{ $message->role === 'ai' ? 'bg-purple-50 border-l-4 border-purple-500' : 'bg-blue-50 border-r-4 border-blue-500' }} rounded-lg p-3">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-medium text-sm {{ $message->role === 'ai' ? 'text-purple-600' : 'text-blue-600' }}">
                                    {{ $message->role === 'ai' ? 'AI INTERVIEWER' : 'CANDIDATE' }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $message->sent_at->format('h:i A') }}</span>
                            </div>
                            <p class="text-gray-700 text-sm">{{ $message->content }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No messages recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function addNote(e) {
        e.preventDefault();
        const input = document.getElementById('noteInput');
        const note = input.value.trim();
        if (!note) return;

        try {
            const response = await fetch('{{ route("admin.add-note", ["interviewId" => $interview->id]) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({ note })
            });

            const data = await response.json();
            if (data.success) {
                location.reload();
            }
        } catch (error) {
            alert('Error adding note: ' + error.message);
        }
    }
</script>
@endpush
