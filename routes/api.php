<?php

use App\Models\Application;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/v1/areas/kalbar', function () {
    return response()->json([
        'region' => 'Kalimantan Barat',
        'data' => Area::orderBy('id')->get(['id', 'name', 'branch_name', 'branch_address', 'code']),
    ]);
});

Route::get('/v1/applications/track', function (Request $request) {
    $query = trim((string) $request->input('query', ''));
    if ($query === '') {
        return response()->json(['message' => 'Parameter query (ticket_code atau phone) wajib diisi.'], 422);
    }

    $phone = preg_replace('/[^0-9]/', '', $query);

    $app = Application::with(['area:id,name,branch_name', 'product:id,name,slug', 'assignedAo:id,name,phone'])
        ->whereRaw('UPPER(ticket_code) = ?', [strtoupper($query)])
        ->when($phone !== '', fn ($q) => $q->orWhere('applicant_phone', $phone))
        ->latest()
        ->first();

    if (!$app) {
        return response()->json(['message' => 'Data pengajuan tidak ditemukan.'], 404);
    }

    return response()->json([
        'ticket_code' => $app->ticket_code,
        'applicant_name' => $app->applicant_name,
        'branch' => $app->area?->branch_name,
        'area' => $app->area?->name,
        'product' => $app->product?->name,
        'status' => $app->status,
        'status_label' => $app->status_label,
        'step' => $app->step_number,
        'assigned_ao' => $app->assignedAo?->name,
        'updated_at' => $app->updated_at,
    ]);
});
