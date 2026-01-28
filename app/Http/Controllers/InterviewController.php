<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\InterviewMessage;
use App\Models\InterviewSetting;
use App\Services\ClaudeService;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function start(string $code)
    {
        $setting = InterviewSetting::where('session_code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        return view('interview.start', compact('setting'));
    }

    public function begin(Request $request, string $code)
    {
        $setting = InterviewSetting::where('session_code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        $request->validate([
            'candidate_name' => 'nullable|string|max:255',
            'candidate_email' => 'nullable|email|max:255',
        ]);

        // Create interview session
        $interview = Interview::create([
            'interview_setting_id' => $setting->id,
            'candidate_name' => $request->candidate_name,
            'candidate_email' => $request->candidate_email,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'interview_id' => $interview->id,
        ]);
    }

    public function room(string $code, int $interviewId)
    {
        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interview = Interview::with('messages')->findOrFail($interviewId);

        return view('interview.room', compact('setting', 'interview'));
    }

    public function getFirstQuestion(string $code, int $interviewId)
    {
        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interview = Interview::findOrFail($interviewId);

        $claude = new ClaudeService();

        $context = [
            'job_title' => $setting->job_title,
            'company_name' => $setting->company_name,
            'job_description' => $setting->job_description,
            'resume_text' => $setting->resume_text,
            'focus_areas' => $setting->focus_areas,
            'criteria_weights' => $setting->criteria_weights,
            'custom_questions' => $setting->custom_questions,
            'conversation_history' => [],
        ];

        $aiResponse = $claude->generateInterviewQuestion($context);

        if ($aiResponse) {
            // Save AI message
            InterviewMessage::create([
                'interview_id' => $interview->id,
                'role' => 'ai',
                'content' => $aiResponse,
                'sent_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => $aiResponse,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to generate question',
        ], 500);
    }

    public function sendMessage(Request $request, string $code, int $interviewId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interview = Interview::with('messages')->findOrFail($interviewId);

        // Save user message
        InterviewMessage::create([
            'interview_id' => $interview->id,
            'role' => 'user',
            'content' => $request->message,
            'sent_at' => now(),
        ]);

        // Build conversation history
        $conversationHistory = [];
        foreach ($interview->messages()->orderBy('sent_at')->get() as $msg) {
            $conversationHistory[] = [
                'role' => $msg->role === 'ai' ? 'assistant' : 'user',
                'content' => $msg->content,
            ];
        }

        // Add current message
        $conversationHistory[] = [
            'role' => 'user',
            'content' => $request->message,
        ];

        $claude = new ClaudeService();

        $context = [
            'job_title' => $setting->job_title,
            'company_name' => $setting->company_name,
            'job_description' => $setting->job_description,
            'resume_text' => $setting->resume_text,
            'focus_areas' => $setting->focus_areas,
            'criteria_weights' => $setting->criteria_weights,
            'custom_questions' => $setting->custom_questions,
            'conversation_history' => $conversationHistory,
        ];

        $aiResponse = $claude->processInterviewResponse($request->message, $context);

        if ($aiResponse) {
            // Save AI response
            InterviewMessage::create([
                'interview_id' => $interview->id,
                'role' => 'ai',
                'content' => $aiResponse,
                'sent_at' => now(),
            ]);

            // Update duration
            $duration = now()->diffInSeconds($interview->started_at);
            $interview->update(['duration_seconds' => $duration]);

            return response()->json([
                'success' => true,
                'message' => $aiResponse,
                'duration' => $duration,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to get AI response',
        ], 500);
    }

    public function endInterview(Request $request, string $code, int $interviewId)
    {
        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interview = Interview::with('messages')->findOrFail($interviewId);

        // Build conversation history for analysis
        $conversationHistory = [];
        foreach ($interview->messages()->orderBy('sent_at')->get() as $msg) {
            $conversationHistory[] = [
                'role' => $msg->role === 'ai' ? 'assistant' : 'user',
                'content' => $msg->content,
            ];
        }

        $claude = new ClaudeService();

        $context = [
            'job_title' => $setting->job_title,
            'company_name' => $setting->company_name,
            'job_description' => $setting->job_description ?? '',
            'resume_text' => $setting->resume_text ?? '',
            'conversation_history' => $conversationHistory,
        ];

        $analysis = $claude->generateFinalAnalysis($context);

        $interview->update([
            'status' => 'completed',
            'ended_at' => now(),
            'duration_seconds' => now()->diffInSeconds($interview->started_at),
            'analysis_result' => $analysis,
            'overall_score' => $analysis['overall_score'] ?? null,
            'ai_pitch' => $analysis['ai_pitch'] ?? null,
            'key_strengths' => $analysis['key_strengths'] ?? null,
            'potential_gaps' => $analysis['potential_gaps'] ?? null,
            'missing_keywords' => $analysis['missing_keywords'] ?? null,
            'quantifiable_metrics' => $analysis['quantifiable_metrics'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'analysis' => $analysis,
            'results_url' => route('admin.results', ['code' => $code, 'interviewId' => $interviewId]),
        ]);
    }

    public function getMessages(string $code, int $interviewId)
    {
        $interview = Interview::with('messages')->findOrFail($interviewId);

        $messages = $interview->messages()->orderBy('sent_at')->get()->map(function ($msg) {
            return [
                'role' => $msg->role,
                'content' => $msg->content,
                'time' => $msg->sent_at->format('h:i A'),
            ];
        });

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'duration' => $interview->duration_seconds,
        ]);
    }
}
