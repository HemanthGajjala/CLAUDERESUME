<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI Resume Interview')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
        }
        .ai-orb {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #c084fc, #8b5cf6, #6366f1);
            animation: pulse-orb 2s ease-in-out infinite;
            box-shadow: 0 0 60px rgba(139, 92, 246, 0.5);
        }
        @keyframes pulse-orb {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.05); opacity: 1; }
        }
        .listening .ai-orb {
            animation: listening-pulse 0.5s ease-in-out infinite;
        }
        @keyframes listening-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .focus-card {
            transition: all 0.2s;
        }
        .focus-card:hover {
            border-color: #8b5cf6;
        }
        .focus-card.selected {
            border-color: #8b5cf6;
            background-color: #f5f3ff;
        }
        .question-input {
            background-color: #f8fafc;
            border: none;
            border-radius: 8px;
            padding: 16px;
            width: 100%;
            transition: all 0.2s;
        }
        .question-input:focus {
            outline: none;
            background-color: #f1f5f9;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    @yield('content')

    <script>
        // Global CSRF token for AJAX
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
    @stack('scripts')
</body>
</html>
