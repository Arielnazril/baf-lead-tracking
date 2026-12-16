<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
        public function surveyReports(): HasMany
    {
        return $this->hasMany(\App\Models\SurveyReport::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(\App\Models\InstallmentPayment::class)->orderBy('installment_number');
    }


    protected $fillable = [
        'ticket_code',
        'applicant_name',
        'applicant_phone',
        'address',
        'area_id',
        'financing_product_id',
        'assigned_ao_id',
        'estimated_amount',
        'tenor_months',
        'status',
        'decision_note',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(FinancingProduct::class, 'financing_product_id');
    }

    public function assignedAo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_ao_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function followUpLogs(): HasMany
    {
        return $this->hasMany(FollowUpLog::class)->latest();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->latest();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'NEW_LEAD' => 'Data Diterima',
            'FOLLOW_UP' => 'Sedang Dihubungi / Survei Petugas',
            'DOC_VERIFICATION' => 'Pengecekan Berkas',
            'CREDIT_REVIEW' => 'Analisis Persetujuan Kredit',
            'APPROVED' => 'Pengajuan Disetujui',
            'REJECTED' => 'Pengajuan Belum Disetujui',
            default => $this->status,
        };
    }

    public function getStepNumberAttribute(): int
    {
        return match ($this->status) {
            'NEW_LEAD' => 1,
            'FOLLOW_UP' => 2,
            'DOC_VERIFICATION', 'CREDIT_REVIEW' => 3,
            'APPROVED', 'REJECTED' => 4,
            default => 1,
        };
    }
}
