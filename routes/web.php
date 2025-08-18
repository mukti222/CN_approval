<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // ⬅ Tambahkan ini
use App\Http\Controllers\CN_PageController;
use App\Http\Controllers\CN_UCNApproval;
use App\Http\Controllers\CN_UPCNApproval;
use App\Http\Controllers\BudgetRayonController;
// CN Routes Group
Route::prefix('cn')->middleware(['auth'])->group(function () {
    // ========================================== cn/dashboard ==============================================
    Route::get('/dashboard', [CN_PageController::class, 'Dasbboard']);
    // ========================================== cn/dashboard ==============================================

    // =========================================== form usulan cn ===========================================
    Route::get('/form-usulan-cn', [CN_PageController::class, 'form_usulancn'])->name('form_usulancn')    ;
    Route::post('/store-usulan-cn', [CN_PageController::class, 'store_usulancn'])->name('store_usulancn');
    Route::get('/monitor-ucn', [CN_PageController::class, 'monitor_ucn'])->name('monitor_ucn');
    Route::get('/detail-ucn/{id}', [CN_PageController::class, 'detail_ucn'])->name('detail_ucn');
    // =========================================== monitor usulan cn ===========================================

    // =========================================== form pencairan cn ===========================================
    Route::get('/form-pencairan-cn', [CN_PageController::class, 'form'])->name('form_pencairancn');
    Route::post('/store-upcn', [CN_PageController::class, 'store_upcn'])->name('store_upcn');
    Route::get('/monitor-upcn', [CN_PageController::class, 'monitor_upcn'])->name('monitor_upcn');
    Route::get('/detail-upcn/{id}', [CN_PageController::class, 'detail_upcn'])->name('detail_upcn');
    // =========================================== form pencairan cn ===========================================

    // =========================================== Route print PDF UCN
    Route::get('/print-ucn/{id}', [\App\Http\Controllers\CN_UCNPrint::class, 'print'])->name('print_ucn');
    Route::get('/print-upcn/{id}', [\App\Http\Controllers\CN_UPCNPrint::class, 'print'])->name('print_upcn');
    // =========================================== Route print PDF UCN

    // =========================================== Route show HTML print UCN
    Route::get('/previewprint-ucn/{id}', [\App\Http\Controllers\CN_UCNPrint::class, 'show'])->name('cn.show_print_ucn');
    Route::get('/previewprint-upcn/{id}', [\App\Http\Controllers\CN_UPCNPrint::class, 'show'])->name('cn.show_print_upcn');
    // =========================================== Route show HTML print UCN

    //============================================ approval UCN ==================================================
    Route::post('/ucn/approval/approve', [CN_UCNApproval::class, 'approve'])->name('ucn.approval.approve');
    Route::post('/ucn/approval/reject', [CN_UCNApproval::class, 'reject'])->name('ucn.approval.reject');
    //============================================ approval UCN ===================================================

    //============================================ approval function UPCN ========================================
    Route::post('/upcn/approval/approve', [CN_UPCNApproval::class, 'approve'])->name('upcn.approval.approve');
    Route::post('/upcn/approval/reject', [CN_UPCNApproval::class, 'reject'])->name('upcn.approval.reject');
    //============================================ approval function UPCN ========================================

    // =========================================== UCN Revise Routes (AE Role Only) ==============================
    Route::get('/revise-ucn/{id}', [CN_PageController::class, 'revise_ucn'])->name('revise_ucn')->middleware('ae.role');
    Route::post('/update-ucn/{id}', [CN_PageController::class, 'update_ucn'])->name('update_ucn')->middleware('ae.role');
    // =========================================== UCN Revise Routes ===========================================

    // =========================================== UPCN Revise Routes (AE Role Only) ===========================
    Route::get('/revise-upcn/{id}', [CN_PageController::class, 'revise_upcn'])->name('revise_upcn')->middleware('ae.role');
    Route::post('/update-upcn/{id}', [CN_PageController::class, 'update_upcn'])->name('update_upcn')->middleware('ae.role');
    // =========================================== UPCN Revise Routes ===========================================

    // =========================================== Tracking Approval UCN ===========================================
    Route::get('/tracking-ucn-approval/{id}', [CN_PageController::class, 'detail_track_ucn_approval'])->name('tracking_ucn_approval');
    Route::get('/tracking-upcn-approval/{id}', [CN_PageController::class, 'detail_track_upcn_approval'])->name('tracking_upcn_approval');
    // =========================================== Tracking Approval UCN ===========================================
});

// Route::get('/budget-rayon-form', [BudgetRayonController::class, 'budgetrayon_form'])->name('budgetrayon_form');
// Route::post('/budgetrayon/update', [BudgetRayonController::class, 'updateBudgetRayon'])->name('budgetrayon.update');
// Route::post('/budgetrayon/save', [BudgetRayonController::class, 'saveBudgetRayon'])->name('budgetrayon.save');


Route::post('/force-logout', function () {
    Auth::logout();
    // return redirect()->route('login.form');
})->name('force.logout');


require __DIR__.'/auth.php';

// implementasi dengan BREEZE DILARANG DISINI
// harus di dalam AUTH.PHP
//  Route::middleware('guest')->group(function () {
// ############### COBA2 LOGIN KE SMUA, DENGAN CEK ROLE