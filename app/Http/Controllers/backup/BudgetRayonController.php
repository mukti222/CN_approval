<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BudgetRayonController extends Controller
{
    public function budgetrayon_form(Request $request)
    {
        $rayonList = ['RAY1', 'RAY2', 'RAY3'];
        // $rayonList = DB::table('budgetrayon')->select('rayon')->distinct()->pluck('rayon');
        $selectedRayon = $request->input('rayon');
        $selectedTahun = $request->input('tahun');

        // Mapping display name <-> code name
        $lobMap = [
            'ANAKONDA' => 'AQUA',
            'BANTENG' => 'BTNG',
            'CENDRAWASIH' => 'CDRH',
            'RAJAWALI' => 'RJWI',
            'SERIGALA' => 'COMP',
            'GVET' => 'GVET',
        ];
        $displayLobs = array_keys($lobMap);
        $codeLobs = array_values($lobMap);

        $budgetrayon = [];
        $gvet = [];
        if ($selectedRayon && $selectedTahun) {
            $data = DB::table('budgetrayon')
                ->where('rayon', $selectedRayon)
                ->whereYear('period', $selectedTahun)
                ->whereIn('lob', $codeLobs)
                ->get();

            // Susun data utama
            foreach ($displayLobs as $displayLob) {
                for ($bulan = 1; $bulan <= 12; $bulan++) {
                    $budgetrayon[$displayLob][$bulan] = 0;
                }
            }
            foreach ($data as $row) {
                $displayLob = array_search($row->lob, $lobMap);
                if ($displayLob) {
                    $bulan = (int)date('n', strtotime($row->period));
                    $budgetrayon[$displayLob][$bulan] = $row->budget;
                }
            }

            // Data untuk tabel GVET
            foreach ($data as $row) {
                if ($row->lob === 'GVET') {
                    $bulan = (int)date('n', strtotime($row->period));
                    $gvet[$bulan] = $row->budget;
                }
            }
            for ($bulan = 1; $bulan <= 12; $bulan++) {
                if (!isset($gvet[$bulan])) $gvet[$bulan] = 0;
            }
        }

        // Daftar tahun (2020-2100)
        $tahunList = range(2020, 2100);
        $now = Carbon::now();
        $currentYear = $now->year;
        $currentMonth = $now->month;

        return view('budgetrayon.budgetrayon_form', [
            'rayonList' => $rayonList,
            'selectedRayon' => $selectedRayon,
            'tahunList' => $tahunList,
            'selectedTahun' => $selectedTahun,
            'budgetrayon' => $budgetrayon,
            'gvet' => $gvet,
            'currentYear' => $currentYear,
            'currentMonth' => $currentMonth,
            'lobMap' => $lobMap,
        ]);
    }

    public function updateBudgetRayon(Request $request)
    {
        $validated = $request->validate([
            'lob' => 'required|string',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'rayon' => 'required|string',
            'value' => 'required|integer',
        ]);

        // Mapping display name <-> code name
        $lobMap = [
            'ANAKONDA' => 'AQUA',
            'BANTENG' => 'BTNG',
            'CENDRAWASIH' => 'CDRH',
            'RAJAWALI' => 'RJWI',
            'SERIGALA' => 'COMP',
            'GVET' => 'GVET',
        ];
        $codeLob = $lobMap[$validated['lob']] ?? $validated['lob'];

        // Hitung period (misal: 2025-08-01 00:00:00)
        $period = sprintf('%04d-%02d-01 00:00:00', $validated['tahun'], $validated['bulan']);

        // Update or Insert
        $affected = DB::table('budgetrayon')->updateOrInsert(
            [
                'rayon' => $validated['rayon'],
                'lob' => $codeLob,
                'period' => $period,
            ],
            [
                'budget' => $validated['value'],
                'updated_at' => now(),
            ]
        );

        return response()->json(['success' => true, 'message' => 'Budget updated']);
    }

    public function saveBudgetRayon(Request $request)
    {
        \Log::info('saveBudgetRayon called', $request->all());

        $request->validate([
            'rayon' => 'required|string',
            'tahun' => 'required|integer',
            'budget' => 'required|array',
        ]);
        \Log::info('Validation passed', $request->all());

        $rayon = $request->input('rayon');
        $tahun = $request->input('tahun');
        $budget = $request->input('budget');
        $lobMap = [
            'ANAKONDA' => 'AQUA',
            'BANTENG' => 'BTNG',
            'CENDRAWASIH' => 'CDRH',
            'RAJAWALI' => 'RJWI',
            'SERIGALA' => 'COMP',
            'GVET' => 'GVET',
        ];

        foreach ($budget as $displayLob => $bulanArr) {
            $codeLob = $lobMap[$displayLob] ?? $displayLob;
            foreach ($bulanArr as $bulan => $value) {
                $period = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
                \Log::info('InsertOrUpdate', [
                    'rayon' => $rayon,
                    'lob' => $codeLob,
                    'period' => $period,
                    'budget' => $value,
                ]);
                DB::table('budgetrayon')->updateOrInsert(
                    [
                        'rayon' => $rayon,
                        'lob' => $codeLob,
                        'period' => $period,
                    ],
                    [
                        'budget' => $value,
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return response()->json(['success' => true]);
    }
}