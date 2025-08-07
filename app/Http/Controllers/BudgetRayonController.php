<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BudgetRayonController extends Controller
{
    public function budgetrayon_form(Request $request){
        // $rayonList = ['BNDG', 'CIREBON', 'RAY3', 'RAY4'];
        $rayonList = DB::table('ahd_master_rayon')->pluck('nama_rayon')->toArray();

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
            // $data = DB::table('dummy_BR')
            $data = DB::table('AHD_BUDGET_SALES_RAYON')
                ->where('RAYON', $selectedRayon)
                ->whereYear('PERIOD', $selectedTahun)
                ->whereIn('LOB', $codeLobs)
                ->get();

            // Susun data utama
            foreach ($displayLobs as $displayLob) {
                for ($bulan = 1; $bulan <= 12; $bulan++) {
                    $budgetrayon[$displayLob][$bulan] = 0;
                }
            }
            foreach ($data as $row) {
                $displayLob = array_search($row->LOB, $lobMap);
                if ($displayLob) {
                    $bulan = (int)date('n', strtotime($row->PERIOD));
                    $budgetrayon[$displayLob][$bulan] = $row->BUDGET;
                }
            }

            // Data untuk tabel GVET
            foreach ($data as $row) {
                if ($row->LOB === 'GVET') {
                    $bulan = (int)date('n', strtotime($row->PERIOD));
                    $gvet[$bulan] = $row->BUDGET;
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



    public function updateBudgetRayon(Request $request) {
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
        // DB::table('dummy_BR')->updateOrInsert(
        DB::table('AHD_BUDGET_SALES_RAYON')->updateOrInsert(
            [
                'RAYON' => $validated['rayon'],
                'LOB' => $codeLob,
                'PERIOD' => $period,
            ],
            [
                'BUDGET' => $validated['value'],
                // 'updated_at' => now(),
                // 'cabang' => 'DUMMY', // <-- tambahkan ini
            ]
        );
        return redirect()->back()->with('success', 'Data berhasil disimpan.');

    }

    public function saveBudgetRayon(Request $request) {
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
                    'RAYON' => $rayon,
                    'LOB' => $codeLob,
                    'PERIOD' => $period,
                    'BUDGET' => $value,
                ]);
                // DB::table('dummy_BR')->updateOrInsert(
                DB::table('AHD_BUDGET_SALES_RAYON')->updateOrInsert(
                    [
                        'RAYON' => $rayon,
                        'LOB' => $codeLob,
                        'PERIOD' => $period,
                    ],
                    [
                        'BUDGET' => $value,
                        // 'updated_at' => now(),
                        // 'cabang' => 'DUMMY', // <-- tambahkan ini
                    ]
                );
            }
        }
        return redirect()->back()->with('success', 'Data berhasil disimpan.');

    }


    // public function updateBudgetRayon(Request $request){
    //     $validated = $request->validate([
    //         'lob' => 'required|string',
    //         'bulan' => 'required|integer|min:1|max:12',
    //         'tahun' => 'required|integer',
    //         'rayon' => 'required|string',
    //         'value' => 'required|integer',
    //     ]);

    //     // Mapping display name <-> code name
    //     $lobMap = [
    //         'ANAKONDA' => 'AQUA',
    //         'BANTENG' => 'BTNG',
    //         'CENDRAWASIH' => 'CDRH',
    //         'RAJAWALI' => 'RJWI',
    //         'SERIGALA' => 'COMP',
    //         'GVET' => 'GVET',
    //     ];
    //     $codeLob = $lobMap[$validated['lob']] ?? $validated['lob'];

    //     // Hitung period (misal: 2025-08-01 00:00:00)
    //     $period = sprintf('%04d-%02d-01 00:00:00', $validated['tahun'], $validated['bulan']);

    //     // Update or Insert
    //     // $affected = DB::table('AHD_BUDGET_SALES_RAYON')->updateOrInsert(
    //     $affected = DB::table('dummy_BR')->updateOrInsert(
    //         [
    //             'rayon' => $validated['rayon'],
    //             'lob' => $codeLob,
    //             'period' => $period,
    //         ],
    //         [
    //             'budget' => $validated['value'],
    //             'updated_at' => now(),
    //             // 'cabang' => 'DUMMY', // <-- tambahkan ini
    //         ]
    //     );

    //     // return response()->json(['success' => true, 'message' => 'Budget updated']);
    //     return redirect()->back()->with('success', 'Data berhasil disimpan.');
    // }

    // public function saveBudgetRayon(Request $request){
    //     \Log::info('saveBudgetRayon called', $request->all());

    //     $request->validate([
    //         'rayon' => 'required|string',
    //         'tahun' => 'required|integer',
    //         'budget' => 'required|array',
    //     ]);
    //     \Log::info('Validation passed', $request->all());

    //     $rayon = $request->input('rayon');
    //     $tahun = $request->input('tahun');
    //     $budget = $request->input('budget');
    //     $lobMap = [
    //         'ANAKONDA' => 'AQUA',
    //         'BANTENG' => 'BTNG',
    //         'CENDRAWASIH' => 'CDRH',
    //         'RAJAWALI' => 'RJWI',
    //         'SERIGALA' => 'COMP',
    //         'GVET' => 'GVET',
    //     ];

    //     foreach ($budget as $displayLob => $bulanArr) {
    //         $codeLob = $lobMap[$displayLob] ?? $displayLob;
    //         foreach ($bulanArr as $bulan => $value) {
    //             $period = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
    //             \Log::info('InsertOrUpdate', [
    //                 'rayon' => $rayon,
    //                 'lob' => $codeLob,
    //                 'period' => $period,
    //                 'budget' => $value,
    //             ]);
    //             DB::table('dummy_BR')->updateOrInsert(
    //             // DB::table('AHD_BUDGET_SALES_RAYON')->updateOrInsert(
    //                 [
    //                     'rayon' => $rayon,
    //                     'lob' => $codeLob,
    //                     'period' => $period,
    //                 ],
    //                 [
    //                     'budget' => $value,
    //                     'updated_at' => now(),
    //                     // 'cabang' => 'DUMMY', // <-- tambahkan ini
    //                 ]
    //             );
    //         }
    //     }

    //     // return response()->json(['success' => true]);
        // return redirect()->back()->with('success', 'Data berhasil disimpan.');
    // }
}



// dummy_BR ddl:
// CREATE TABLE AHDdev3.dbo.dummy_BR (
// 	id bigint IDENTITY(1,1) NOT NULL,
// 	CABANG varchar(255) COLLATE SQL_Latin1_General_CP1_CI_AS NULL,
// 	RAYON varchar(255) COLLATE SQL_Latin1_General_CP1_CI_AS NULL,
// 	LOB varchar(255) COLLATE SQL_Latin1_General_CP1_CI_AS NULL,
// 	PERIOD date NULL,
// 	BUDGET float NULL,
// 	created_at datetime NULL,
// 	updated_at datetime NULL,
// 	CONSTRAINT PK__budgetra__3213E83F81322A2F PRIMARY KEY (id)
// );