<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UCNApproval;

class CN_UCNApproval extends Controller
{
    public function approve(Request $request){
        $request->validate([
            'ucn_id' => 'required|integer',
            'role' => 'required|string',
            'note' => 'nullable|string'
        ]);

        // Update data UCNApproval
        $approval = UCNApproval::where('ucn_id', $request->ucn_id)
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
            'ucn_id' => 'required|integer',
            'role' => 'required|string',
            'note' => 'nullable|string'
        ]);

        // Update data UCNApproval
        $approval = UCNApproval::where('ucn_id', $request->ucn_id)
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

