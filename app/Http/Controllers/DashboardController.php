<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Area;
use App\Models\FollowUpLog;
use App\Models\User;
use App\Services\LeadWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $baseQuery = Application::with([
            'area',
            'product',
            'assignedAo',
            'documents',
            'followUpLogs.user',
            'statusHistories.changer',
        ]);

        if (!$user->isSupervisor()) {
            $baseQuery->where('assigned_ao_id', $user->id);
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'new_lead' => (clone $baseQuery)->where('status', 'NEW_LEAD')->count(),
            'in_progress' => (clone $baseQuery)->whereIn('status', ['FOLLOW_UP', 'DOC_VERIFICATION', 'CREDIT_REVIEW'])->count(),
            'approved' => (clone $baseQuery)->where('status', 'APPROVED')->count(),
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

        $aoList = User::where('role', 'ao')->with('area')->orderBy('name')->get();

        $waLinks = [];
        foreach ($applications as $app) {
            if ($app->applicant_phone) {
                $waLinks[$app->id] = $this->workflow->buildWhatsAppUrl(
                    $app->applicant_phone,
                    "Halo Kak {$app->applicant_name}, saya {$user->name} dari BAF Pontianak terkait pengajuan Anda dengan kode {$app->ticket_code}."
                );
            }
        }

        return view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
            'applications' => $applications,
            'areas' => Area::orderBy('name')->get(),
            'aoList' => $aoList,
            'filters' => [
                'status' => $statusFilter,
                'area_id' => $areaFilter,
                'search' => $search,
            ],
            'waLinks' => $waLinks,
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

        return back()->with('success', 'Catatan follow-up berhasil disimpan.');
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

            return back()->with('success', 'Status pengajuan berhasil diperbarui dan tercatat di audit log.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function assignAo(Request $request, Application $application): RedirectResponse
    {
        if (!Auth::user()->isSupervisor()) {
            abort(403, 'Hanya Supervisor yang dapat menugaskan atau memindahkan AO.');
        }

        $validated = $request->validate([
            'assigned_ao_id' => ['required', 'exists:users,id'],
        ]);

        $ao = User::where('id', $validated['assigned_ao_id'])->where('role', 'ao')->firstOrFail();
        $application->update(['assigned_ao_id' => $ao->id]);

        return back()->with('success', "Pengajuan {$application->ticket_code} dialihkan ke AO {$ao->name}.");
    }

    private function authorizeAccess(Application $application): void
    {
        $user = Auth::user();
        if (!$user->isSupervisor() && (int) $application->assigned_ao_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan milik AO lain.');
        }
    }
}
