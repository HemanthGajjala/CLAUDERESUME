<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ClaudeService
{
    private string $apiKey;
    private string $apiUrl = 'https://api.anthropic.com/v1/messages';
    private string $model = 'claude-opus-4-5-20251101';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key');
    }

    public function chat(array $messages, string $systemPrompt = '', int $maxTokens = 4096): ?array
    {
        try {
            $payload = [
                'model' => $this->model,
                'max_tokens' => $maxTokens,
                'messages' => $messages,
            ];

            if (!empty($systemPrompt)) {
                $payload['system'] = $systemPrompt;
            }

            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ])->timeout(120)->post($this->apiUrl, $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Claude API Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Claude API Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    public function generateInterviewQuestion(array $context): ?string
    {
        $systemPrompt = $this->buildInterviewerSystemPrompt($context);

        $messages = $context['conversation_history'] ?? [];

        if (empty($messages)) {
            $messages = [
                ['role' => 'user', 'content' => 'Start the interview by introducing yourself and asking the first question.']
            ];
        }

        $response = $this->chat($messages, $systemPrompt);

        if ($response && isset($response['content'][0]['text'])) {
            return $response['content'][0]['text'];
        }

        return null;
    }

    public function analyzeResume(string $resumeText, string $jobDescription, array $criteriaWeights = []): ?array
    {
        $systemPrompt = <<<PROMPT
You are an expert resume analyst and recruiter. Analyze the provided resume against the job description and provide a comprehensive evaluation.

You must respond with a valid JSON object containing the following fields:
{
    "overall_score": <number 0-100>,
    "ai_pitch": "<string - 2-3 sentences pitch for why this candidate is a good match>",
    "key_strengths": ["<strength 1>", "<strength 2>", ...],
    "potential_gaps": ["<gap 1>", "<gap 2>", ...],
    "missing_keywords": ["<keyword 1>", "<keyword 2>", ...],
    "quantifiable_metrics": {
        "team_size": {"value": "<number or string>", "unit": "<string>"},
        "performance": {"value": "<percentage or string>", "unit": "<string>"},
        "cost_reduction": {"value": "<string>", "unit": "<string>"},
        "projects": {"value": "<number or string>", "unit": "<string>"}
    },
    "screening_status": {
        "accepted": <number>,
        "total": <number>
    }
}

Consider these criteria weights when scoring (higher weight = more important):
PROMPT;

        if (!empty($criteriaWeights)) {
            foreach ($criteriaWeights as $criteria => $weight) {
                $systemPrompt .= "\n- {$criteria}: {$weight}%";
            }
        }

        $messages = [
            [
                'role' => 'user',
                'content' => "RESUME:\n{$resumeText}\n\nJOB DESCRIPTION:\n{$jobDescription}\n\nPlease analyze this resume and provide the evaluation in JSON format."
            ]
        ];

        $response = $this->chat($messages, $systemPrompt);

        if ($response && isset($response['content'][0]['text'])) {
            $text = $response['content'][0]['text'];

            // Extract JSON from response
            preg_match('/\{[\s\S]*\}/', $text, $matches);
            if (!empty($matches[0])) {
                return json_decode($matches[0], true);
            }
        }

        return null;
    }

    private function buildInterviewerSystemPrompt(array $context): string
    {
        $prompt = "You are an AI interviewer conducting a professional job interview. Be conversational, friendly, but professional.\n\n";

        // Add job context
        if (!empty($context['job_title'])) {
            $prompt .= "Position: {$context['job_title']}\n";
        }
        if (!empty($context['company_name'])) {
            $prompt .= "Company: {$context['company_name']}\n";
        }
        if (!empty($context['job_description'])) {
            $prompt .= "Job Description: {$context['job_description']}\n\n";
        }

        // Add resume context
        if (!empty($context['resume_text'])) {
            $prompt .= "Candidate's Resume:\n{$context['resume_text']}\n\n";
        }

        // Add focus areas
        if (!empty($context['focus_areas'])) {
            $prompt .= "Focus Areas (prioritize questions in these areas):\n";
            foreach ($context['focus_areas'] as $area) {
                $prompt .= "- {$area}\n";
            }
            $prompt .= "\n";
        }

        // Add criteria weights
        if (!empty($context['criteria_weights'])) {
            $prompt .= "Evaluation Criteria Weights:\n";
            foreach ($context['criteria_weights'] as $criteria => $weight) {
                $prompt .= "- {$criteria}: {$weight}%\n";
            }
            $prompt .= "\n";
        }

        // Add custom questions
        if (!empty($context['custom_questions'])) {
            $prompt .= "Custom Questions to Ask (incorporate these naturally):\n";
            foreach ($context['custom_questions'] as $i => $question) {
                $num = $i + 1;
                $prompt .= "{$num}. {$question}\n";
            }
            $prompt .= "\n";
        }

        $prompt .= <<<INSTRUCTIONS

Interview Guidelines:
1. Start with a warm greeting and introduction
2. Ask questions one at a time, don't overwhelm the candidate
3. Follow up on interesting answers with probing questions
4. Cover technical skills, experience, and behavioral aspects based on the focus areas
5. Include the custom questions naturally in the conversation
6. Be encouraging but maintain professional objectivity
7. Adapt your questions based on the candidate's responses
8. Keep responses concise and conversational (1-3 sentences for follow-ups, slightly longer for main questions)
9. At the end of the interview (after 8-10 exchanges), wrap up professionally

Remember: You're having a real conversation. Listen to what the candidate says and respond appropriately.
INSTRUCTIONS;

        return $prompt;
    }

    public function processInterviewResponse(string $userResponse, array $context): ?string
    {
        $systemPrompt = $this->buildInterviewerSystemPrompt($context);

        $messages = $context['conversation_history'] ?? [];
        $messages[] = ['role' => 'user', 'content' => $userResponse];

        $response = $this->chat($messages, $systemPrompt);

        if ($response && isset($response['content'][0]['text'])) {
            return $response['content'][0]['text'];
        }

        return null;
    }

    public function generateFinalAnalysis(array $context): ?array
    {
        $systemPrompt = <<<PROMPT
You are an expert interviewer providing a final assessment. Based on the interview conversation and resume, provide a comprehensive evaluation.

Respond with a valid JSON object:
{
    "overall_score": <number 0-100>,
    "ai_pitch": "<2-3 sentence pitch about this candidate>",
    "key_strengths": ["<strength based on interview>", ...],
    "potential_gaps": ["<concern or gap identified>", ...],
    "missing_keywords": ["<skill not demonstrated>", ...],
    "quantifiable_metrics": {
        "team_size": {"value": "<from resume/interview>", "unit": "people"},
        "performance": {"value": "<percentage>", "unit": "improvement"},
        "cost_reduction": {"value": "<amount>", "unit": "annually"},
        "projects": {"value": "<number>", "unit": "on time"}
    },
    "interview_summary": "<brief summary of how the interview went>",
    "recommendation": "<hire/maybe/pass with reasoning>"
}
PROMPT;

        $conversationText = "";
        foreach ($context['conversation_history'] as $msg) {
            $role = $msg['role'] === 'user' ? 'Candidate' : 'Interviewer';
            $conversationText .= "{$role}: {$msg['content']}\n\n";
        }

        $messages = [
            [
                'role' => 'user',
                'content' => "RESUME:\n{$context['resume_text']}\n\nJOB DESCRIPTION:\n{$context['job_description']}\n\nINTERVIEW TRANSCRIPT:\n{$conversationText}\n\nProvide final analysis in JSON format."
            ]
        ];

        $response = $this->chat($messages, $systemPrompt, 8192);

        if ($response && isset($response['content'][0]['text'])) {
            $text = $response['content'][0]['text'];
            preg_match('/\{[\s\S]*\}/', $text, $matches);
            if (!empty($matches[0])) {
                return json_decode($matches[0], true);
            }
        }

        return null;
    }
}
