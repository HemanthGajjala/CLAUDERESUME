@extends('layouts.app')

@section('title', 'Dashboard - AI Resume Interview')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('admin.index') }}" class="text-purple-600 hover:text-purple-700 flex items-center text-sm mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Admin
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Interview Dashboard</h1>
                <p class="text-gray-600 mt-1">Session: <span class="font-mono font-bold text-purple-600">{{ $setting->session_code }}</span></p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Interview URL:</p>
                <div class="flex items-center gap-2">
                    <code class="bg-gray-100 px-3 py-1 rounded text-sm">{{ route('interview.start', ['code' => $setting->session_code]) }}</code>
                    <button onclick="copyUrl()" class="text-purple-600 hover:text-purple-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Interview Settings Summary -->
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Interview Configuration</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Job Title</p>
                    <p class="font-medium">{{ $setting->job_title ?? 'Not specified' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Company</p>
                    <p class="font-medium">{{ $setting->company_name ?? 'Not specified' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Focus Areas</p>
                    <p class="font-medium">{{ count($setting->focus_areas ?? []) }} selected</p>
                </div>
            </div>
        </div>

        <!-- Interviews List -->
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Interview Sessions</h2>

            @if($interviews->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <p class="text-gray-500">No interviews yet</p>
                    <p class="text-sm text-gray-400 mt-1">Share the interview URL with candidates to get started</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($interviews as $interview)
                        <div class="border rounded-lg p-4 hover:border-purple-300 transition-colors">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-medium text-gray-900">
                                        {{ $interview->candidate_name ?? 'Anonymous Candidate' }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $interview->created_at->format('M d, Y h:i A') }}
                                        @if($interview->duration_seconds)
                                            · {{ floor($interview->duration_seconds / 60) }}:{{ str_pad($interview->duration_seconds % 60, 2, '0', STR_PAD_LEFT) }} duration
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-4">
                                    @if($interview->overall_score)
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-green-500">{{ $interview->overall_score }}%</div>
                                            <div class="text-xs text-gray-500">Match Score</div>
                                        </div>
                                    @endif
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($interview->status === 'completed') bg-green-100 text-green-700
                                        @elseif($interview->status === 'in_progress') bg-yellow-100 text-yellow-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $interview->status)) }}
                                    </span>
                                    <a href="{{ route('admin.results', ['code' => $setting->session_code, 'interviewId' => $interview->id]) }}"
                                       class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm">
                                        View Results
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function copyUrl() {
        navigator.clipboard.writeText('{{ route('interview.start', ['code' => $setting->session_code]) }}');
        alert('URL copied to clipboard!');
    }
</script>
@endsection
