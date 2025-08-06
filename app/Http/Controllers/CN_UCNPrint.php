<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UCN;
use App\Models\UpcnRole;
use Barryvdh\DomPDF\Facade\Pdf;

class CN_UCNPrint extends Controller
{
    public function print($id)
    {
        // Ambil data UCN dan relasi yang diperlukan
        $ucn = \DB::table('form_ucn')->where('id', $id)->first();
        $ucn_informasi_produk_hargadan_cn = \DB::table('informasi_produk_harga_dan_cn')->where('ucn_id', $id)->get();
        // Data approval dan user by role
        $ucn_approvals = \DB::table('ucn_approval')->where('ucn_id', $id)->get();
        $users_by_role = $this->getUsersByRoleforUCN();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('cn.print_ucn', compact('ucn', 'ucn_informasi_produk_hargadan_cn', 'users_by_role', 'ucn_approvals'));
        $no = str_replace(['/', '\\'], '-', $ucn->no);
        return $pdf->stream('ucn_'.$no.'.pdf');
    }

    public function show($id)
    {
        $ucn = \DB::table('form_ucn')->where('id', $id)->first();
        $ucn_informasi_produk_hargadan_cn = \DB::table('informasi_produk_harga_dan_cn')->where('ucn_id', $id)->get();
        $ucn_approvals = \DB::table('ucn_approval')->where('ucn_id', $id)->get();
        $users_by_role = $this->getUsersByRoleforUCN();
        return view('cn.print_ucn', compact('ucn', 'ucn_informasi_produk_hargadan_cn', 'users_by_role', 'ucn_approvals'));
    }

    private function getUsersByRoleforUCN(){
        $roles = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
        $users_by_role = [];
        foreach ($roles as $role) {
            $upcnRole = UpcnRole::where('role', $role)->first();
            if ($upcnRole) {
                $users = $upcnRole->users()->get();
                $users_by_role[$role] = $users->pluck('nama_lengkap')->first() ?? 'N/A';
            } else {
                $users_by_role[$role] = 'N/A';
            }
        }
        return $users_by_role;
    }
} 