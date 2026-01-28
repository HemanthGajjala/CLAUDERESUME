<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Interview extends Model
{
    protected $fillable = [
        'interview_setting_id',
        'candidate_name',
        'candidate_email',
        'status',
        'started_at',
        'ended_at',
        'duration_seconds',
        'analysis_result',
        'overall_score',
        'ai_pitch',
        'key_strengths',
        'potential_gaps',
        'missing_keywords',
        'quantifiable_metrics',
        'notes',
        'screening_answers',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'analysis_result' => 'array',
        'key_strengths' => 'array',
        'potential_gaps' => 'array',
        'missing_keywords' => 'array',
        'quantifiable_metrics' => 'array',
        'notes' => 'array',
        'screening_answers' => 'array',
    ];

    public function setting(): BelongsTo
    {
        return $this->belongsTo(InterviewSetting::class, 'interview_setting_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(InterviewMessage::class);
    }
}
