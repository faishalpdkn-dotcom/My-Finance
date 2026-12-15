<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $service): View
    {
        $data = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $start = $data['start_date'] ?? now()->startOfMonth()->toDateString();
        $end = $data['end_date'] ?? now()->endOfMonth()->toDateString();
        $year = (int) ($data['year'] ?? now()->year);

        $user = $request->user();

        return view('reports.index', [
            'report' => $service->generate($user, $start, $end),
            'monthly' => $service->monthly($user, $year),
            'start' => $start,
            'end' => $end,
            'year' => $year,
        ]);
    }
}
