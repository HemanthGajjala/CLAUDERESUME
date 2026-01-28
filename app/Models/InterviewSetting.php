<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewSetting extends Model
{
    protected $fillable = [
        'session_code',
        'custom_questions',
        'focus_areas',
        'criteria_weights',
        'resume_text',
        'resume_file_path',
        'job_description',
        'job_title',
        'company_name',
        'is_active',
    ];

    protected $casts = [
        'custom_questions' => 'array',
        'focus_areas' => 'array',
        'criteria_weights' => 'array',
        'is_active' => 'boolean',
    ];

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'interview_setting_id');
    }

    public static function generateSessionCode(): string
    {
        do {
            $code = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        } while (self::where('session_code', $code)->exists());

        return $code;
    }
}
