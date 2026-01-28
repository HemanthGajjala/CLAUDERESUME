@extends('layouts.app')

@section('title', 'Admin - AI Resume Interview')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('home') }}" class="text-purple-600 hover:text-purple-700 flex items-center text-sm mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Home
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            </div>
            <a href="{{ route('admin.setup') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                + New Interview
            </a>
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Access Existing Interview</h2>
            <p class="text-gray-600 mb-4">Enter your interview session code to view the dashboard.</p>

            <form onsubmit="goToDashboard(event)" class="flex gap-4">
                <input type="text" id="dashboardCode" placeholder="Enter session code"
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 uppercase">
                <button type="submit" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    View Dashboard
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function goToDashboard(e) {
        e.preventDefault();
        const code = document.getElementById('dashboardCode').value.trim().toUpperCase();
        if (code) {
            window.location.href = `/admin/dashboard/${code}`;
        }
    }
</script>
@endsection
