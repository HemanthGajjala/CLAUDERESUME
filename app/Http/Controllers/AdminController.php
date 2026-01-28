<?php

namespace App\Http\Controllers;

use App\Models\InterviewSetting;
use App\Models\Interview;
use App\Services\ClaudeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function setup()
    {
        return view('admin.setup');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'custom_questions' => 'nullable|array',
            'custom_questions.*' => 'nullable|string',
            'focus_areas' => 'nullable|array',
            'criteria_weights' => 'nullable|array',
            'resume' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
        ]);

        // Filter out empty questions
        $customQuestions = array_filter($validated['custom_questions'] ?? [], fn($q) => !empty(trim($q)));

        // Process resume file
        $resumeText = '';
        $resumePath = null;

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $resumePath = $file->store('resumes', 'public');

            // Extract text from resume
            $resumeText = $this->extractTextFromFile($file);
        }

        // Create interview setting
        $setting = InterviewSetting::create([
            'session_code' => InterviewSetting::generateSessionCode(),
            'job_title' => $validated['job_title'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'job_description' => $validated['job_description'] ?? null,
            'custom_questions' => array_values($customQuestions),
            'focus_areas' => $validated['focus_areas'] ?? [],
            'criteria_weights' => $validated['criteria_weights'] ?? [],
            'resume_text' => $resumeText,
            'resume_file_path' => $resumePath,
        ]);

        return response()->json([
            'success' => true,
            'session_code' => $setting->session_code,
            'interview_url' => route('interview.start', ['code' => $setting->session_code]),
        ]);
    }

    public function dashboard(string $code)
    {
        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interviews = $setting->interviews()->with('messages')->latest()->get();

        return view('admin.dashboard', compact('setting', 'interviews'));
    }

    public function results(string $code, int $interviewId)
    {
        $setting = InterviewSetting::where('session_code', $code)->firstOrFail();
        $interview = Interview::with('messages')->findOrFail($interviewId);

        return view('admin.results', compact('setting', 'interview'));
    }

    public function analyzeResume(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx,txt|max:10240',
            'job_description' => 'required|string',
            'criteria_weights' => 'nullable|array',
        ]);

        $resumeText = $this->extractTextFromFile($request->file('resume'));

        $claude = new ClaudeService();
        $analysis = $claude->analyzeResume(
            $resumeText,
            $request->job_description,
            $request->criteria_weights ?? []
        );

        if ($analysis) {
            return response()->json([
                'success' => true,
                'analysis' => $analysis,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to analyze resume',
        ], 500);
    }

    private function extractTextFromFile($file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $content = '';

        if ($extension === 'txt') {
            $content = file_get_contents($file->getRealPath());
        } elseif ($extension === 'pdf') {
            // Basic PDF text extraction
            $content = $this->extractPdfText($file->getRealPath());
        } elseif (in_array($extension, ['doc', 'docx'])) {
            $content = $this->extractDocxText($file->getRealPath());
        }

        return $content;
    }

    private function extractPdfText(string $path): string
    {
        // Try using pdftotext if available
        $output = '';
        $command = "pdftotext " . escapeshellarg($path) . " -";

        exec($command, $outputLines, $returnCode);

        if ($returnCode === 0) {
            $output = implode("\n", $outputLines);
        } else {
            // Fallback: basic extraction
            $content = file_get_contents($path);
            // Extract readable text between stream markers
            preg_match_all('/stream\s*\n(.*?)\nendstream/s', $content, $matches);
            foreach ($matches[1] as $stream) {
                $text = @gzuncompress($stream);
                if ($text !== false) {
                    preg_match_all('/\((.*?)\)/', $text, $textMatches);
                    $output .= implode(' ', $textMatches[1]);
                }
            }
        }

        return trim($output) ?: 'Unable to extract text from PDF. Please provide a text version.';
    }

    private function extractDocxText(string $path): string
    {
        $content = '';

        $zip = new \ZipArchive();
        if ($zip->open($path) === true) {
            $xmlContent = $zip->getFromName('word/document.xml');
            $zip->close();

            if ($xmlContent) {
                $xml = simplexml_load_string($xmlContent);
                $xml->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

                $paragraphs = $xml->xpath('//w:p');
                foreach ($paragraphs as $paragraph) {
                    $texts = $paragraph->xpath('.//w:t');
                    $line = '';
                    foreach ($texts as $text) {
                        $line .= (string)$text;
                    }
                    if (!empty($line)) {
                        $content .= $line . "\n";
                    }
                }
            }
        }

        return trim($content) ?: 'Unable to extract text from document.';
    }

    public function addNote(Request $request, int $interviewId)
    {
        $request->validate([
            'note' => 'required|string',
        ]);

        $interview = Interview::findOrFail($interviewId);
        $notes = $interview->notes ?? [];
        $notes[] = [
            'content' => $request->note,
            'created_at' => now()->toISOString(),
        ];

        $interview->update(['notes' => $notes]);

        return response()->json(['success' => true, 'notes' => $notes]);
    }
}
