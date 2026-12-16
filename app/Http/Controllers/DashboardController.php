<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Area;
use App\Models\FollowUpLog;
use App\Models\InstallmentPayment;
use App\Models\SurveyReport;
use App\Models\User;
use App\Services\LeadWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly LeadWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $user = Auth::user();
        $statusFilter = (string) $request->input('status', '');
        $areaFilter = (string) $request->input('area_id', '');
        $search = trim((string) $request->input('search', ''));

        $relations = [
            'area',
            'product',
            'assignedAo',
            'documents',
            'followUpLogs.user',
            'statusHistories.changer',
            'surveyReports.surveyor',
        ];

        if (Schema::hasTable('installment_payments')) {
            $relations[] = 'payments.recorder';
        }

        $baseQuery = Application::with($relations);

        if (!$user->isSupervisor()) {
            $baseQuery->where('assigned_ao_id', $user->id);
        }

        $totalCount = (clone $baseQuery)->count();
        $approvedCount = (clone $baseQuery)->where('status', 'APPROVED')->count();
        $approvalRate = $totalCount > 0 ? round(($approvedCount / $totalCount) * 100, 1) : 0;

        $stats = [
            'total' => $totalCount,
            'new_lead' => (clone $baseQuery)->where('status', 'NEW_LEAD')->count(),
            'in_progress' => (clone $baseQuery)->whereIn('status', ['FOLLOW_UP', 'DOC_VERIFICATION', 'CREDIT_REVIEW'])->count(),
            'approved' => $approvedCount,
            'rejected' => (clone $baseQuery)->where('status', 'REJECTED')->count(),
            'approval_rate' => $approvalRate,
        ];

        $applications = (clone $baseQuery)
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($areaFilter !== '' && $user->isSupervisor(), fn ($q) => $q->where('area_id', $areaFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('ticket_code', 'like', "%{$search}%")
                        ->orWhere('applicant_name', 'like', "%{$search}%")
                        ->orWhere('applicant_phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $aoList = User::where('role', 'ao')->where('is_active', true)->with('area')->orderBy('name')->get();
        $staffList = $user->isSupervisor()
            ? User::with('area')->orderByRaw("CASE WHEN role = 'supervisor' THEN 0 ELSE 1 END")->orderBy('name')->get()
            : collect();

        $branchSummary = [];
        if ($user->isSupervisor()) {
            $areasAll = Area::orderBy('id')->get();
            foreach ($areasAll as $area) {
                $branchSummary[] = [
                    'area' => $area,
                    'total_leads' => Application::where('area_id', $area->id)->count(),
                    'credit_review' => Application::where('area_id', $area->id)->where('status', 'CREDIT_REVIEW')->count(),
                    'approved' => Application::where('area_id', $area->id)->where('status', 'APPROVED')->count(),
                    'staff_count' => User::where('area_id', $area->id)->count(),
                ];
            }
        }

        $capacityChecks = [];
        $paymentSummaries = [];
        $waLinks = [];

        foreach ($applications as $app) {
            $capacityChecks[$app->id] = $this->workflow->evaluateCapacityRatio($app);
            $summary = $this->workflow->summarizePaymentProgress($app);
            $paymentSummaries[$app->id] = $summary;

            if (empty($app->estimated_installment) && !empty($summary['monthly_installment'])) {
                $app->estimated_installment = $summary['monthly_installment'];
            }

            if ($app->applicant_phone) {
                $branchLabel = $app->area?->branch_name ?? 'BAF Kalimantan Barat';
                $waLinks[$app->id] = $this->workflow->buildWhatsAppUrl(
                    $app->applicant_phone,
                    "Halo Kak {$app->applicant_name}, saya {$user->name} dari {$branchLabel} terkait pengajuan Anda dengan kode {$app->ticket_code}."
                );
            }
        }

        return view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
            'applications' => $applications,
            'areas' => Area::orderBy('id')->get(),
            'aoList' => $aoList,
            'staffList' => $staffList,
            'branchSummary' => $branchSummary,
            'capacityChecks' => $capacityChecks,
            'paymentSummaries' => $paymentSummaries,
            'filters' => [
                'status' => $statusFilter,
                'area_id' => $areaFilter,
                'search' => $search,
            ],
            'waLinks' => $waLinks,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $statusFilter = (string) $request->input('status', '');
        $areaFilter = (string) $request->input('area_id', '');
        $search = trim((string) $request->input('search', ''));

        $query = Application::with(['area', 'product', 'assignedAo'])
            ->when(!$user->isSupervisor(), fn ($q) => $q->where('assigned_ao_id', $user->id))
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($areaFilter !== '' && $user->isSupervisor(), fn ($q) => $q->where('area_id', $areaFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('ticket_code', 'like', "%{$search}%")
                        ->orWhere('applicant_name', 'like', "%{$search}%")
                        ->orWhere('applicant_phone', 'like', "%{$search}%");
                });
            })
            ->latest();

        $filename = 'laporan-pembiayaan-baf-kalbar-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'Kode Tiket',
                'Nama Pemohon',
                'No WhatsApp',
                'Cabang',
                'Produk Pembiayaan',
                'Nominal Estimasi (Rp)',
                'Tenor (Bulan)',
                'Estimasi Cicilan/Bln (Rp)',
                'Penghasilan/Bln (Rp)',
                'Status',
                'AO Penanggung Jawab',
                'Tanggal Masuk',
            ]);

            $query->chunk(100, function ($apps) use ($handle) {
                foreach ($apps as $app) {
                    fputcsv($handle, [
                        $app->ticket_code,
                        $app->applicant_name,
                        $app->applicant_phone,
                        $app->area?->branch_name ?? '-',
                        $app->product?->name ?? '-',
                        $app->estimated_amount ?? 0,
                        $app->tenor_months ?? 0,
                        $app->estimated_installment ?? 0,
                        $app->monthly_income ?? 0,
                        $app->status,
                        $app->assignedAo?->name ?? '-',
                        $app->created_at?->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function storeFollowUp(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        $validated = $request->validate([
            'method' => ['required', 'in:whatsapp,telepon,survei_lapangan'],
            'summary' => ['required', 'string', 'max:1000'],
            'next_follow_up_at' => ['nullable', 'date'],
        ]);

        FollowUpLog::create([
            'application_id' => $application->id,
            'user_id' => Auth::id(),
            'method' => $validated['method'],
            'summary' => $validated['summary'],
            'next_follow_up_at' => $validated['next_follow_up_at'] ?? null,
        ]);

        if ($application->status === 'NEW_LEAD') {
            try {
                $this->workflow->transitionStatus(
                    $application,
                    'FOLLOW_UP',
                    Auth::user(),
                    'Status otomatis diperbarui saat mencatat follow-up pertama.'
                );
            } catch (InvalidArgumentException) {
            }
        }

        return back()->with('success', 'Catatan follow-up & jadwal kontak berhasil disimpan.');
    }

    public function storeSurvey(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        $validated = $request->validate([
            'identity_matched' => ['required', 'boolean'],
            'home_ownership' => ['required', 'string', 'max:40'],
            'job_tenure' => ['nullable', 'string', 'max:60'],
            'verified_monthly_income' => ['required', 'integer', 'min:0'],
            'monthly_expenses' => ['required', 'integer', 'min:0'],
            'recommendation' => ['required', 'in:LAYAK,PERTIMBANGAN,TIDAK_LAYAK'],
            'survey_notes' => ['required', 'string', 'max:1500'],
        ]);

        SurveyReport::create([
            'application_id' => $application->id,
            'surveyor_id' => Auth::id(),
            'identity_matched' => (bool) $validated['identity_matched'],
            'home_ownership' => $validated['home_ownership'],
            'job_tenure' => $validated['job_tenure'] ?? null,
            'verified_monthly_income' => $validated['verified_monthly_income'],
            'monthly_expenses' => $validated['monthly_expenses'],
            'recommendation' => $validated['recommendation'],
            'survey_notes' => $validated['survey_notes'],
        ]);

        $application->update([
            'monthly_income' => $validated['verified_monthly_income'],
        ]);

        return back()->with('success', "Laporan hasil survei lapangan ({$validated['recommendation']}) berhasil dicatat.");
    }

    public function storeDocument(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        $validated = $request->validate([
            'document_type' => ['required', 'in:KTP,KK,SLIP_GAJI,UNIT_FOTO'],
            'document_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'verification_status' => ['required', 'in:pending,valid,rejected'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('document_file')->store("applications/{$application->id}", 'local');

        ApplicationDocument::create([
            'application_id' => $application->id,
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'verification_status' => $validated['verification_status'],
            'note' => $validated['note'] ?? null,
            'uploaded_by' => Auth::id(),
        ]);

        if (in_array($application->status, ['NEW_LEAD', 'FOLLOW_UP'], true)) {
            try {
                $this->workflow->transitionStatus(
                    $application,
                    'DOC_VERIFICATION',
                    Auth::user(),
                    "Berkas {$validated['document_type']} diunggah oleh petugas."
                );
            } catch (InvalidArgumentException) {
            }
        }

        return back()->with('success', "Dokumen {$validated['document_type']} berhasil diunggah.");
    }

    public function verifyDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        $this->authorizeAccess($document->application);

        $validated = $request->validate([
            'verification_status' => ['required', 'in:pending,valid,rejected'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'note' => $validated['note'] ?? $document->note,
        ]);

        return back()->with('success', "Status verifikasi berkas {$document->document_type} diubah menjadi {$validated['verification_status']}.");
    }

    public function downloadDocument(ApplicationDocument $document): StreamedResponse
    {
        $this->authorizeAccess($document->application);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->file_path);
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        $validated = $request->validate([
            'status' => ['required', 'in:FOLLOW_UP,DOC_VERIFICATION,CREDIT_REVIEW,APPROVED,REJECTED'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->workflow->transitionStatus(
                $application,
                $validated['status'],
                Auth::user(),
                $validated['note'] ?? null
            );

            return back()->with('success', "Status pengajuan {$application->ticket_code} diperbarui menjadi {$validated['status']}.");
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function storePayment(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        if (!Schema::hasTable('installment_payments')) {
            return back()->with('error', 'Tabel installment_payments belum dimigrasikan. Jalankan php artisan migrate terlebih dahulu.');
        }

        if ($application->status !== 'APPROVED') {
            return back()->with('error', 'Pencatatan pembayaran angsuran hanya dapat dilakukan untuk pengajuan yang sudah berstatus APPROVED.');
        }

        $validated = $request->validate([
            'installment_number' => ['required', 'integer', 'min:1', 'max:120'],
            'contract_number' => ['nullable', 'string', 'max:50'],
            'payment_channel' => ['required', 'string', 'max:60'],
            'payment_reference' => ['nullable', 'string', 'max:80'],
            'amount_paid' => ['required', 'integer', 'min:1000'],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $contractCode = $validated['contract_number']
            ? strtoupper(trim($validated['contract_number']))
            : 'KTR-' . $application->ticket_code;

        InstallmentPayment::create([
            'application_id' => $application->id,
            'recorded_by' => Auth::id(),
            'installment_number' => $validated['installment_number'],
            'contract_number' => $contractCode,
            'payment_channel' => $validated['payment_channel'],
            'payment_reference' => $validated['payment_reference'] ?? null,
            'amount_paid' => $validated['amount_paid'],
            'paid_at' => $validated['paid_at'],
            'note' => $validated['note'] ?? null,
        ]);

        return back()->with('success', "Pembayaran angsuran ke-{$validated['installment_number']} untuk {$application->ticket_code} berhasil dicatat.");
    }

    public function assignAo(Request $request, Application $application): RedirectResponse
    {
        if (!Auth::user()->isSupervisor()) {
            abort(403, 'Hanya Supervisor/Admin Cabang yang dapat menugaskan atau memindahkan AO.');
        }

        $validated = $request->validate([
            'assigned_ao_id' => ['required', 'exists:users,id'],
        ]);

        $ao = User::where('id', $validated['assigned_ao_id'])->where('role', 'ao')->firstOrFail();
        $application->update(['assigned_ao_id' => $ao->id]);

        return back()->with('success', "Pengajuan {$application->ticket_code} dialihkan ke AO {$ao->name}.");
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        if (!Auth::user()->isSupervisor()) {
            abort(403, 'Hanya Supervisor/Admin Cabang yang dapat membuat akun petugas baru.');
        }

        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:25', 'unique:users,employee_code'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:ao,supervisor'],
            'phone' => ['nullable', 'string', 'max:20'],
            'area_id' => ['required', 'exists:areas,id'],
        ]);

        User::create([
            'employee_code' => strtoupper($validated['employee_code']),
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'area_id' => $validated['area_id'],
            'is_active' => true,
        ]);

        return back()->with('success', "Akun petugas {$validated['name']} ({$validated['role']}) berhasil ditambahkan.");
    }

    public function updateStaff(Request $request, User $staff): RedirectResponse
    {
        if (!Auth::user()->isSupervisor()) {
            abort(403, 'Hanya Supervisor/Admin Cabang yang dapat mengubah data akun petugas.');
        }

        $validated = $request->validate([
            'area_id' => ['required', 'exists:areas,id'],
            'role' => ['required', 'in:ao,supervisor'],
            'is_active' => ['required', 'boolean'],
        ]);

        $staff->update([
            'area_id' => $validated['area_id'],
            'role' => $validated['role'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', "Data akun {$staff->name} berhasil diperbarui.");
    }

    public function resetStaffPassword(Request $request, User $staff): RedirectResponse
    {
        if (!Auth::user()->isSupervisor()) {
            abort(403, 'Hanya Supervisor/Admin Cabang yang dapat mereset password petugas.');
        }

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        $staff->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', "Password akun {$staff->name} ({$staff->email}) berhasil direset.");
    }

    private function authorizeAccess(Application $application): void
    {
        $user = Auth::user();
        if (!$user->isSupervisor() && (int) $application->assigned_ao_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan milik AO lain.');
        }
    }
}
