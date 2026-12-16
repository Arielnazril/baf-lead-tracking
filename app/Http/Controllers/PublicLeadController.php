<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Area;
use App\Models\FinancingProduct;
use App\Services\LeadWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicLeadController extends Controller
{
    public function __construct(private readonly LeadWorkflowService $workflow)
    {
    }

    public function index(): View
    {
        return view('public.home', [
            'areas' => Area::orderBy('name')->get(),
            'products' => FinancingProduct::orderBy('id')->get(),
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $application = $this->workflow->createLead($request->validated());

        return redirect()
            ->route('public.track', ['query' => $application->ticket_code])
            ->with('created_ticket', $application->ticket_code);
    }

    public function track(Request $request): View
    {
        $query = trim((string) $request->input('query', ''));
        $application = null;
        $notFound = false;

        if ($query !== '') {
            $normalizedPhone = preg_replace('/[^0-9]/', '', $query);

            $application = Application::with(['area', 'product', 'assignedAo', 'statusHistories'])
                ->whereRaw('UPPER(ticket_code) = ?', [strtoupper($query)])
                ->when($normalizedPhone !== '', function ($q) use ($normalizedPhone) {
                    $q->orWhere('applicant_phone', $normalizedPhone);
                })
                ->latest()
                ->first();

            if (!$application) {
                $notFound = true;
            }
        }

        $aoWhatsAppUrl = null;
        if ($application?->assignedAo?->phone) {
            $aoWhatsAppUrl = $this->workflow->buildWhatsAppUrl(
                $application->assignedAo->phone,
                "Halo Kak {$application->assignedAo->name}, saya {$application->applicant_name} dengan kode pengajuan {$application->ticket_code} ingin menanyakan proses pembiayaan saya."
            );
        }

        return view('public.track', [
            'query' => $query,
            'application' => $application,
            'notFound' => $notFound,
            'aoWhatsAppUrl' => $aoWhatsAppUrl,
        ]);
    }
}
