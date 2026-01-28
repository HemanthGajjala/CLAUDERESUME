@extends('layouts.app')

@section('title', 'Admin Setup - AI Resume Interview')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('home') }}" class="text-purple-600 hover:text-purple-700 flex items-center text-sm mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Home
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Interview Setup</h1>
                <p class="text-gray-600 mt-1">Configure your AI interview parameters</p>
            </div>
        </div>

        <form id="setupForm" enctype="multipart/form-data">
            @csrf

            <!-- Job Details -->
            <div class="card p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Job Details</h2>
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Job Title</label>
                        <input type="text" name="job_title" placeholder="e.g., Senior Full Stack Developer"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                        <input type="text" name="company_name" placeholder="e.g., Tech Corp Inc."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Job Description</label>
                    <textarea name="job_description" rows="5" placeholder="Paste the full job description here..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
                </div>
            </div>

            <!-- Resume Upload -->
            <div class="card p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Resume Upload</h2>
                <p class="text-gray-600 text-sm mb-4">Upload the candidate's resume for the AI to reference during the interview.</p>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-purple-400 transition-colors" id="dropZone">
                    <input type="file" name="resume" id="resumeInput" accept=".pdf,.doc,.docx,.txt" class="hidden">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-gray-600 mb-2">Drag and drop your resume here, or</p>
                    <button type="button" onclick="document.getElementById('resumeInput').click()"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        Browse Files
                    </button>
                    <p class="text-gray-400 text-sm mt-2">Supports PDF, DOC, DOCX, TXT (max 10MB)</p>
                    <p id="fileName" class="text-purple-600 font-medium mt-4 hidden"></p>
                </div>
            </div>

            <!-- Custom Interview Questions -->
            <div class="card p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Custom Interview Questions</h2>
                <p class="text-gray-600 text-sm mb-6">Add specific questions you want the AI to ask the candidate</p>

                <div id="questionsContainer">
                    <div class="question-item mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Question 1</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                                   class="question-input flex-1">
                            <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="question-item mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Question 2</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                                   class="question-input flex-1">
                            <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="question-item mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Question 3</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                                   class="question-input flex-1">
                            <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="question-item mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Question 4</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                                   class="question-input flex-1">
                            <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="question-item mb-4">
                        <label class="block text-sm font-medium text-gray-500 mb-2">Question 5</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                                   class="question-input flex-1">
                            <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="button" onclick="addQuestion()"
                        class="w-full py-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-purple-400 hover:text-purple-600 transition-colors flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add More Questions
                </button>
            </div>

            <!-- Interview Focus Areas -->
            <div class="card p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Interview Focus Areas</h2>
                <p class="text-gray-600 text-sm mb-6">Select what the AI should focus on during the interview</p>

                <div class="space-y-3">
                    <label class="focus-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer" id="focus-technical">
                        <div class="flex items-start">
                            <input type="checkbox" name="focus_areas[]" value="Technical Aspects" class="mt-1 mr-3 h-4 w-4 text-purple-600 rounded" onchange="toggleFocusCard(this)">
                            <div>
                                <span class="font-medium text-gray-900">Technical Aspects</span>
                                <span class="text-gray-500 ml-2">Focus on technical skills, architecture, and system design</span>
                            </div>
                        </div>
                    </label>

                    <label class="focus-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer" id="focus-coding">
                        <div class="flex items-start">
                            <input type="checkbox" name="focus_areas[]" value="Coding Aspects" class="mt-1 mr-3 h-4 w-4 text-purple-600 rounded" onchange="toggleFocusCard(this)">
                            <div>
                                <span class="font-medium text-gray-900">Coding Aspects</span>
                                <span class="text-gray-500 ml-2">Focus on coding abilities, algorithms, and problem-solving</span>
                            </div>
                        </div>
                    </label>

                    <label class="focus-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer" id="focus-quantifiable">
                        <div class="flex items-start">
                            <input type="checkbox" name="focus_areas[]" value="Quantifiable Skills" class="mt-1 mr-3 h-4 w-4 text-purple-600 rounded" onchange="toggleFocusCard(this)">
                            <div>
                                <span class="font-medium text-gray-900">Quantifiable Skills</span>
                                <span class="text-gray-500 ml-2">Focus on measurable achievements and metrics</span>
                            </div>
                        </div>
                    </label>

                    <label class="focus-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer" id="focus-leadership">
                        <div class="flex items-start">
                            <input type="checkbox" name="focus_areas[]" value="Leadership Skills" class="mt-1 mr-3 h-4 w-4 text-purple-600 rounded" onchange="toggleFocusCard(this)">
                            <div>
                                <span class="font-medium text-gray-900">Leadership Skills</span>
                                <span class="text-gray-500 ml-2">Focus on team management, mentoring, and leadership</span>
                            </div>
                        </div>
                    </label>

                    <label class="focus-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer" id="focus-custom">
                        <div class="flex items-start">
                            <input type="checkbox" name="focus_areas[]" value="Custom Focus" class="mt-1 mr-3 h-4 w-4 text-purple-600 rounded" onchange="toggleFocusCard(this)">
                            <div>
                                <span class="font-medium text-gray-900">Custom Focus</span>
                                <span class="text-gray-500 ml-2">Specify custom focus areas below</span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Resume Matching Criteria Weights -->
            <div class="card p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Resume Matching Criteria Weights</h2>
                <p class="text-gray-600 text-sm mb-6">Drag the pentagon points to adjust how much each factor influences the AI match score</p>

                <div class="flex justify-center mb-8">
                    <canvas id="radarChart" width="400" height="400"></canvas>
                </div>

                <div class="flex flex-wrap justify-center gap-3 mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-200">
                        <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                        Technical Skills
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-purple-50 border border-purple-200">
                        <span class="w-3 h-3 bg-purple-500 rounded-full mr-2"></span>
                        Experience
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-pink-50 border border-pink-200">
                        <span class="w-3 h-3 bg-pink-500 rounded-full mr-2"></span>
                        Education
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-orange-50 border border-orange-200">
                        <span class="w-3 h-3 bg-orange-500 rounded-full mr-2"></span>
                        Cultural Fit
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-50 border border-green-200">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        Communication
                    </span>
                </div>

                <p class="text-center text-gray-500 text-sm">Drag the points to adjust matching criteria importance</p>

                <!-- Hidden inputs for criteria weights -->
                <input type="hidden" name="criteria_weights[technical_skills]" id="weight_technical" value="70">
                <input type="hidden" name="criteria_weights[experience]" id="weight_experience" value="80">
                <input type="hidden" name="criteria_weights[education]" id="weight_education" value="60">
                <input type="hidden" name="criteria_weights[cultural_fit]" id="weight_cultural" value="50">
                <input type="hidden" name="criteria_weights[communication]" id="weight_communication" value="65">
            </div>

            <!-- Info Banner -->
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6">
                <p class="text-purple-800 text-sm">
                    <svg class="w-5 h-5 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    You can add custom questions and notes for interviewers, with AI interview notes. The data isn't saved by us and is processed securely.
                </p>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn"
                    class="w-full py-4 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-semibold text-lg">
                Create Interview Session
            </button>
        </form>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="card max-w-md w-full mx-4 p-8 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Interview Created!</h3>
        <p class="text-gray-600 mb-4">Share this code with the candidate:</p>
        <div class="bg-gray-100 rounded-lg p-4 mb-4">
            <span id="sessionCode" class="text-2xl font-mono font-bold text-purple-600"></span>
        </div>
        <p class="text-sm text-gray-500 mb-6">Interview URL:</p>
        <input type="text" id="interviewUrl" readonly class="w-full px-4 py-2 bg-gray-50 border rounded-lg text-sm text-gray-600 mb-4">
        <div class="flex gap-3">
            <button onclick="copyUrl()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Copy URL
            </button>
            <a id="dashboardLink" href="#" class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-center">
                Go to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let questionCount = 5;
    let radarChart = null;
    let criteriaWeights = {
        technical_skills: 70,
        experience: 80,
        education: 60,
        cultural_fit: 50,
        communication: 65
    };

    // Initialize radar chart
    document.addEventListener('DOMContentLoaded', function() {
        initRadarChart();
    });

    function initRadarChart() {
        const ctx = document.getElementById('radarChart').getContext('2d');

        radarChart = new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Technical Skills', 'Experience', 'Education', 'Cultural Fit', 'Communication'],
                datasets: [{
                    data: [
                        criteriaWeights.technical_skills,
                        criteriaWeights.experience,
                        criteriaWeights.education,
                        criteriaWeights.cultural_fit,
                        criteriaWeights.communication
                    ],
                    backgroundColor: 'rgba(99, 102, 241, 0.2)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: ['#3b82f6', '#8b5cf6', '#ec4899', '#f97316', '#22c55e'],
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 8,
                    pointHoverRadius: 10
                }]
            },
            options: {
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            display: false
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        angleLines: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        pointLabels: {
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            color: '#374151'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                interaction: {
                    mode: 'point'
                }
            }
        });

        // Make chart interactive
        const canvas = document.getElementById('radarChart');
        let isDragging = false;
        let dragIndex = -1;

        canvas.addEventListener('mousedown', function(e) {
            const points = radarChart.getElementsAtEventForMode(e, 'point', { intersect: true }, false);
            if (points.length > 0) {
                isDragging = true;
                dragIndex = points[0].index;
            }
        });

        canvas.addEventListener('mousemove', function(e) {
            if (isDragging && dragIndex >= 0) {
                const rect = canvas.getBoundingClientRect();
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const mouseX = e.clientX - rect.left - centerX;
                const mouseY = e.clientY - rect.top - centerY;

                const distance = Math.sqrt(mouseX * mouseX + mouseY * mouseY);
                const maxDistance = Math.min(centerX, centerY) * 0.7;
                let value = Math.min(100, Math.max(0, (distance / maxDistance) * 100));

                radarChart.data.datasets[0].data[dragIndex] = Math.round(value);
                radarChart.update('none');

                updateWeightInputs();
            }
        });

        canvas.addEventListener('mouseup', function() {
            isDragging = false;
            dragIndex = -1;
        });

        canvas.addEventListener('mouseleave', function() {
            isDragging = false;
            dragIndex = -1;
        });
    }

    function updateWeightInputs() {
        const data = radarChart.data.datasets[0].data;
        document.getElementById('weight_technical').value = data[0];
        document.getElementById('weight_experience').value = data[1];
        document.getElementById('weight_education').value = data[2];
        document.getElementById('weight_cultural').value = data[3];
        document.getElementById('weight_communication').value = data[4];
    }

    function addQuestion() {
        questionCount++;
        const container = document.getElementById('questionsContainer');
        const div = document.createElement('div');
        div.className = 'question-item mb-4';
        div.innerHTML = `
            <label class="block text-sm font-medium text-gray-500 mb-2">Question ${questionCount}</label>
            <div class="flex items-center gap-2">
                <input type="text" name="custom_questions[]" placeholder="e.g., Describe your experience with relevant technology"
                       class="question-input flex-1">
                <button type="button" onclick="removeQuestion(this)" class="p-2 text-gray-400 hover:text-red-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    function removeQuestion(btn) {
        const items = document.querySelectorAll('.question-item');
        if (items.length > 1) {
            btn.closest('.question-item').remove();
            renumberQuestions();
        }
    }

    function renumberQuestions() {
        const items = document.querySelectorAll('.question-item');
        items.forEach((item, index) => {
            item.querySelector('label').textContent = `Question ${index + 1}`;
        });
        questionCount = items.length;
    }

    function toggleFocusCard(checkbox) {
        const card = checkbox.closest('.focus-card');
        if (checkbox.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    }

    // File upload handling
    const dropZone = document.getElementById('dropZone');
    const resumeInput = document.getElementById('resumeInput');
    const fileName = document.getElementById('fileName');

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-purple-400', 'bg-purple-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-purple-400', 'bg-purple-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-purple-400', 'bg-purple-50');
        if (e.dataTransfer.files.length) {
            resumeInput.files = e.dataTransfer.files;
            updateFileName();
        }
    });

    resumeInput.addEventListener('change', updateFileName);

    function updateFileName() {
        if (resumeInput.files.length) {
            fileName.textContent = resumeInput.files[0].name;
            fileName.classList.remove('hidden');
        }
    }

    // Form submission
    document.getElementById('setupForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Creating...';

        const formData = new FormData(this);

        try {
            const response = await fetch('{{ route("admin.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken
                }
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('sessionCode').textContent = data.session_code;
                document.getElementById('interviewUrl').value = data.interview_url;
                document.getElementById('dashboardLink').href = `/admin/dashboard/${data.session_code}`;
                document.getElementById('successModal').classList.remove('hidden');
                document.getElementById('successModal').classList.add('flex');
            } else {
                alert('Error creating interview: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            alert('Error: ' + error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Create Interview Session';
        }
    });

    function copyUrl() {
        const input = document.getElementById('interviewUrl');
        input.select();
        document.execCommand('copy');
        alert('URL copied to clipboard!');
    }
</script>
@endpush
