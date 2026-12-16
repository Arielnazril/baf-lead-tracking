<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LeadWorkflowService
{
    public function createLead(array $data): Application
    {
        return DB::transaction(function () use ($data) {
            $ao = $this->findBestAoForArea((int) $data['area_id']);
            $amount = isset($data['estimated_amount']) ? (int) $data['estimated_amount'] : null;
            $tenor = (int) ($data['tenor_months'] ?? 24);
            $monthlyIncome = isset($data['monthly_income']) ? (int) $data['monthly_income'] : null;

            $application = Application::create([
                'ticket_code' => $this->generateTicketCode(),
                'applicant_name' => $data['applicant_name'],
                'applicant_phone' => $this->normalizePhone($data['applicant_phone']),
                'address' => $data['address'] ?? null,
                'occupation_type' => $data['occupation_type'] ?? 'Karyawan / Pegawai',
                'monthly_income' => $monthlyIncome,
                'area_id' => $data['area_id'],
                'financing_product_id' => $data['financing_product_id'],
                'assigned_ao_id' => $ao?->id,
                'estimated_amount' => $amount,
                'tenor_months' => $tenor,
                'estimated_installment' => $this->calculateIndicativeInstallment($amount, $tenor),
                'status' => 'NEW_LEAD',
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => null,
                'to_status' => 'NEW_LEAD',
                'changed_by' => null,
                'note' => 'Pengajuan masuk dari kanal digital Kalbar' . ($ao ? " • Routing otomatis ke AO {$ao->name}" : ''),
            ]);

            return $application;
        });
    }

    /**
     * Menghitung estimasi angsuran bulanan nasabah ke BAF.
     * Default memakai ilustrasi awal (bukan penawaran mengikat).
     */
    public function calculateIndicativeInstallment(
        ?int $amount,
        int $tenor,
        int $downPaymentAmount = 0,
        float $totalMultiplier = 1.18
    ): ?int {
        if (!$amount || $amount <= 0 || $tenor <= 0) {
            return null;
        }

        $financedPrincipal = max(0, $amount - max(0, $downPaymentAmount));
        if ($financedPrincipal <= 0) {
            return 0;
        }

        return (int) round(($financedPrincipal * $totalMultiplier) / $tenor);
    }

    public function evaluateCapacityRatio(Application $application): array
    {
        $income = (int) ($application->monthly_income ?? 0);
        $installment = (int) ($application->estimated_installment ?? 0);

        if ($income <= 0 || $installment <= 0) {
            return [
                'ratio_percent' => null,
                'label' => 'Perlu Data Penghasilan & Nominal',
                'tone' => 'neutral',
            ];
        }

        $ratio = round(($installment / $income) * 100, 1);

        if ($ratio <= 35) {
            return [
                'ratio_percent' => $ratio,
                'label' => "Sehat ({$ratio}% dari penghasilan)",
                'tone' => 'good',
            ];
        }

        if ($ratio <= 50) {
            return [
                'ratio_percent' => $ratio,
                'label' => "Perlu Perhatian ({$ratio}% dari penghasilan)",
                'tone' => 'warn',
            ];
        }

        return [
            'ratio_percent' => $ratio,
            'label' => "Beban Tinggi ({$ratio}% dari penghasilan)",
            'tone' => 'high',
        ];
    }

    /**
     * Ringkasan pembayaran angsuran setelah pengajuan disetujui (APPROVED).
     */
    public function summarizePaymentProgress(Application $application): array
    {
        $tenorMonths = max(1, (int) ($application->tenor_months ?? 12));
        $monthlyInstallment = (int) ($application->estimated_installment
            ?? $this->calculateIndicativeInstallment(
                $application->estimated_amount ? (int) $application->estimated_amount : null,
                $tenorMonths
            )
            ?? 0);

        $payments = $application->relationLoaded('payments')
            ? $application->payments
            : collect();

        $paidCount = $payments->count();
        $totalPaid = (int) $payments->sum('amount_paid');
        $estimatedTotalObligation = $monthlyInstallment * $tenorMonths;
        $remainingBalance = max(0, $estimatedTotalObligation - $totalPaid);

        return [
            'paid_count' => $paidCount,
            'tenor_months' => $tenorMonths,
            'monthly_installment' => $monthlyInstallment,
            'total_paid' => $totalPaid,
            'estimated_total_obligation' => $estimatedTotalObligation,
            'remaining_balance' => $remainingBalance,
        ];
    }

    public function transitionStatus(Application $application, string $newStatus, User $actor, ?string $note = null): Application
    {
        $allowedTransitions = [
            'NEW_LEAD' => ['FOLLOW_UP', 'REJECTED'],
            'FOLLOW_UP' => ['DOC_VERIFICATION', 'REJECTED'],
            'DOC_VERIFICATION' => ['CREDIT_REVIEW', 'FOLLOW_UP', 'REJECTED'],
            'CREDIT_REVIEW' => ['APPROVED', 'REJECTED', 'DOC_VERIFICATION'],
        ];

        $currentStatus = $application->status;

        if ($currentStatus === $newStatus) {
            throw new InvalidArgumentException("Pengajuan sudah berada pada tahap {$currentStatus}.");
        }

        if (in_array($newStatus, ['APPROVED', 'REJECTED'], true) && $currentStatus !== 'CREDIT_REVIEW') {
            throw new InvalidArgumentException("Keputusan {$newStatus} hanya dapat dilakukan setelah pengajuan berada pada tahap CREDIT_REVIEW (saat ini: {$currentStatus}).");
        }

        if (!isset($allowedTransitions[$currentStatus]) || !in_array($newStatus, $allowedTransitions[$currentStatus], true)) {
            throw new InvalidArgumentException("Transisi status dari {$currentStatus} ke {$newStatus} tidak mengikuti alur proses.");
        }

        if ($newStatus === 'CREDIT_REVIEW') {
            $hasValidKtp = $application->documents()
                ->where('document_type', 'KTP')
                ->where('verification_status', 'valid')
                ->exists();

            if (!$hasValidKtp) {
                throw new InvalidArgumentException('Dokumen KTP wajib diunggah dan berstatus VALID sebelum masuk ke tahap CREDIT_REVIEW.');
            }
        }

        if (in_array($newStatus, ['APPROVED', 'REJECTED'], true) && !$actor->isSupervisor()) {
            throw new InvalidArgumentException('Hanya akun Supervisor yang berwenang menetapkan keputusan akhir (APPROVED / REJECTED).');
        }

        return DB::transaction(function () use ($application, $currentStatus, $newStatus, $actor, $note) {
            $application->update([
                'status' => $newStatus,
                'decision_note' => in_array($newStatus, ['APPROVED', 'REJECTED'], true) ? $note : $application->decision_note,
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => $currentStatus,
                'to_status' => $newStatus,
                'changed_by' => $actor->id,
                'note' => $note,
            ]);

            return $application->fresh();
        });
    }

    public function buildWhatsAppUrl(string $phone, string $message): string
    {
        $normalized = $this->normalizePhone($phone);
        if (str_starts_with($normalized, '0')) {
            $normalized = '62' . substr($normalized, 1);
        }

        return 'https://wa.me/' . $normalized . '?text=' . urlencode($message);
    }

    private function findBestAoForArea(int $areaId): ?User
    {
        return User::where('role', 'ao')
            ->where('area_id', $areaId)
            ->where('is_active', true)
            ->withCount(['assignedApplications as active_leads_count' => function ($query) {
                $query->whereNotIn('status', ['APPROVED', 'REJECTED']);
            }])
            ->orderBy('active_leads_count')
            ->first();
    }

    private function generateTicketCode(): string
    {
        $nextId = (Application::max('id') ?? 0) + 1;
        return 'BAF-KB-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/[^0-9]/', '', $phone) ?? $phone;
    }
}
