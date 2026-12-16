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

            $application = Application::create([
                'ticket_code' => $this->generateTicketCode(),
                'applicant_name' => $data['applicant_name'],
                'applicant_phone' => $this->normalizePhone($data['applicant_phone']),
                'address' => $data['address'] ?? null,
                'area_id' => $data['area_id'],
                'financing_product_id' => $data['financing_product_id'],
                'assigned_ao_id' => $ao?->id,
                'estimated_amount' => $data['estimated_amount'] ?? null,
                'tenor_months' => $data['tenor_months'] ?? 24,
                'status' => 'NEW_LEAD',
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => null,
                'to_status' => 'NEW_LEAD',
                'changed_by' => null,
                'note' => 'Pengajuan masuk dari formulir publik' . ($ao ? " (Otomatis ditugaskan ke AO {$ao->name})" : ''),
            ]);

            return $application;
        });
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

        if (!isset($allowedTransitions[$currentStatus]) || !in_array($newStatus, $allowedTransitions[$currentStatus], true)) {
            throw new InvalidArgumentException("Perubahan status dari {$currentStatus} ke {$newStatus} tidak diizinkan.");
        }

        if ($newStatus === 'CREDIT_REVIEW') {
            $hasValidKtp = $application->documents()
                ->where('document_type', 'KTP')
                ->where('verification_status', 'valid')
                ->exists();

            if (!$hasValidKtp) {
                throw new InvalidArgumentException('Dokumen KTP wajib diunggah dan diverifikasi valid sebelum masuk ke Credit Review.');
            }
        }

        if (in_array($newStatus, ['APPROVED', 'REJECTED'], true) && !$actor->isSupervisor()) {
            throw new InvalidArgumentException('Hanya Branch Supervisor yang berwenang menetapkan keputusan akhir.');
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
            ->withCount(['assignedApplications as active_leads_count' => function ($query) {
                $query->whereNotIn('status', ['APPROVED', 'REJECTED']);
            }])
            ->orderBy('active_leads_count')
            ->first();
    }

    private function generateTicketCode(): string
    {
        $nextId = (Application::max('id') ?? 0) + 1;
        return 'BAF-PTK-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/[^0-9]/', '', $phone) ?? $phone;
    }
}
