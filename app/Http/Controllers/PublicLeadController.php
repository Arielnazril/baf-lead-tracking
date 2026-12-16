<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicLeadRequest;
use App\Models\Application;
use App\Models\Area;
use App\Models\FinancingProduct;
use App\Services\LeadWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicLeadController extends Controller
{
    public function __construct(private readonly LeadWorkflowService $workflow)
    {
    }

    public function index(): View
    {
        $productsQuery = FinancingProduct::query();
        if (Schema::hasColumn('financing_products', 'is_active')) {
            $productsQuery->where('is_active', true);
        }

        return view('public.home', [
            'areas' => Area::orderBy('id')->get(),
            'products' => $productsQuery->orderBy('id')->get(),
        ]);
    }

    public function store(StorePublicLeadRequest $request): RedirectResponse
    {
        $application = $this->workflow->createLead($request->validated());

        return redirect()
            ->route('public.track', ['query' => $application->ticket_code])
            ->with('created_ticket', $application->ticket_code)
            ->with('success', "Pengajuan berhasil dikirim! Kode tracking Anda: {$application->ticket_code}");
    }

    public function track(Request $request): View
    {
        $query = trim((string) $request->input('query', ''));
        $application = null;
        $notFound = false;

        if ($query !== '') {
            $normalizedPhone = preg_replace('/[^0-9]/', '', $query);

            $relations = [
                'area',
                'product',
                'assignedAo',
                'statusHistories.changer',
            ];

            if (Schema::hasTable('installment_payments')) {
                $relations[] = 'payments';
            }

            $application = Application::with($relations)
                ->where(function ($q) use ($query, $normalizedPhone) {
                    $q->where('ticket_code', 'like', "%{$query}%");

                    if ($normalizedPhone !== '') {
                        $q->orWhere('applicant_phone', 'like', "%{$normalizedPhone}%");
                    }
                })
                ->latest()
                ->first();

            if (!$application) {
                $notFound = true;
            }
        }

        $aoWhatsAppUrl = null;
        if ($application && $application->assignedAo?->phone) {
            $aoWhatsAppUrl = $this->workflow->buildWhatsAppUrl(
                $application->assignedAo->phone,
                "Halo Kak {$application->assignedAo->name}, saya ingin menanyakan progres pengajuan pembiayaan dengan kode {$application->ticket_code}."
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
