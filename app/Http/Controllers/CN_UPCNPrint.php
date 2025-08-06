<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UPCN;
use Barryvdh\DomPDF\Facade\Pdf;

class CN_UPCNPrint extends Controller
{
    public function print($id)
    {
        // Ambil data UPCN dan relasi yang diperlukan
        $upcn = \DB::table('form_upcns')->where('id', $id)->first();
        $upcn_sales = \DB::table('upcn_sales')->where('upcn_id', $id)->get();
        
        // Data approval dan user by role
        $upcn_approvals = \DB::table('upcn_approval')->where('upcn_id', $id)->get();
        $users_by_role = [];
        foreach(['AE','AS','RAM','MS','SSO','AR','PE','SM','CGM','FAM'] as $role) {
            $userApproval = $upcn_approvals->where('role', $role)->first();
            if ($userApproval && $userApproval->user_id) {
                $user = \DB::table('users')->where('id', $userApproval->user_id)->first();
                $users_by_role[$role] = $user ? $user->name ?? $user->nama_lengkap ?? 'N/A' : 'N/A';
            } else {
                $users_by_role[$role] = 'N/A';
            }
        }
        
        $pdf = Pdf::loadView('cn.print_upcn', compact('upcn', 'upcn_sales', 'upcn_approvals', 'users_by_role'));
        $no = str_replace(['/', '\\'], '-', $upcn->nomeroutlet ?? $upcn->id);
        return $pdf->stream('upcn_'.$no.'.pdf');
    }

    public function show($id)
    {
        $upcn = \DB::table('form_upcns')->where('id', $id)->first();
        $upcn_sales = \DB::table('upcn_sales')->where('upcn_id', $id)->get();
        $upcn_approvals = \DB::table('upcn_approval')->where('upcn_id', $id)->get();
        $users_by_role = [];
        foreach(['AE','AS','RAM','MS','SSO','AR','PE','SM','CGM','FAM'] as $role) {
            $userApproval = $upcn_approvals->where('role', $role)->first();
            if ($userApproval && $userApproval->user_id) {
                $user = \DB::table('users')->where('id', $userApproval->user_id)->first();
                $users_by_role[$role] = $user ? $user->name ?? $user->nama_lengkap ?? 'N/A' : 'N/A';
            } else {
                $users_by_role[$role] = 'N/A';
            }
        }
        return view('cn.print_upcn', compact('upcn', 'upcn_sales', 'upcn_approvals', 'users_by_role'));
    }
}
