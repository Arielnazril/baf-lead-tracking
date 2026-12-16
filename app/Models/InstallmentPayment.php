<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallmentPayment extends Model
{
    protected $fillable = [
        'application_id',
        'recorded_by',
        'installment_number',
        'contract_number',
        'payment_channel',
        'payment_reference',
        'amount_paid',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'paid_at' => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
