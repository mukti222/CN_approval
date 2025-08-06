<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UPCNApproval;
use App\Models\FormUPCN;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CN_UPCNApproval extends Controller
{
    public function approve(Request $request){
        $request->validate([
            'upcn_id' => 'required|integer',
            'role' => 'required|string',
            'note' => 'nullable|string'
        ]);

        // Update data UPCNApproval
        $approval = UPCNApproval::where('upcn_id', $request->upcn_id)
            ->where('role', $request->role)
            ->first();

        if ($approval) {
            $approval->update([
                'status' => 'Approved',
                'note' => $request->note,
                'action_date' => now()
            ]);

            return redirect()->back()->with('success', $request->role . ' telah approve!');
        }

        return redirect()->back()->with('error', 'Data approval tidak ditemukan!');
    }
    public function reject(Request $request){
        $request->validate([
            'upcn_id' => 'required|integer',
            'role' => 'required|string',
            'note' => 'nullable|string'
        ]);

        // Update data UPCNApproval
        $approval = UPCNApproval::where('upcn_id', $request->upcn_id)
            ->where('role', $request->role)
            ->first();

        if ($approval) {
            $approval->update([
                'status' => 'Rejected',
                'note' => $request->note,
                'action_date' => now()
            ]);

            return redirect()->back()->with('success', $request->role . ' telah reject!');
        }

        return redirect()->back()->with('error', 'Data approval tidak ditemukan!');
    }
} 