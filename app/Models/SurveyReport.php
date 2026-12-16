<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyReport extends Model
{
    protected $fillable = [
        'application_id',
        'surveyor_id',
        'identity_matched',
        'home_ownership',
        'job_tenure',
        'verified_monthly_income',
        'monthly_expenses',
        'recommendation',
        'survey_notes',
    ];

    protected $casts = [
        'identity_matched' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function surveyor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'surveyor_id');
    }

    public function getNetSurplusAttribute(): int
    {
        return (int) $this->verified_monthly_income - (int) $this->monthly_expenses;
    }
}
