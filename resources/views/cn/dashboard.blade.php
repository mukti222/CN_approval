

@extends("master")
@section("content")
<style>
    .cardparent {
        /* layar dibawah 770px maka mrgntop 50px */
        /* layar dibawah 576px maka mrgntop 100px */
    }
    @media (max-width: 770px) {
        .cardparent {
            margin-top: 50px !important;
        }
    }
    @media (max-width: 576px) {
        .cardparent {
            margin-top: 100px !important;
        }
    }
    /* background: linear-gradient(35deg, #c5e5ff 0%, #f7fcff 100%); */
    .dashboard-container {
        /* background: linear-gradient(35deg, #E5F3FE 0%, #E5F3FE 100%); */
        padding: 0px 20px;
        min-height: 100vh;
        font-family: Arial, sans-serif;
    }
    
    .dashboard-row {
        display: flex;
        gap: 24px;
        margin-bottom: 24px;
        justify-content: flex-start;
    }
    @media (max-width: 1030px) {
        .dashboard-row {
            flex-direction: column;
            gap: 16px;
        }
    }

    @media (max-width: 430px) {
        .dashboard-row {
            width: 90%;
        }
    }
    
    .dashboard-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        padding: 10px 28px;
        min-width: 260px;
        min-height: 0px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: 
            transform 0.2s cubic-bezier(.4,2,.6,1), 
            box-shadow 0.2s cubic-bezier(.4,2,.6,1) !important;
    }
    
    .dashboard-card:hover {
        transform: scale(1.04) translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        cursor: pointer;
        z-index: 2;
    }
    
    .dashboard-card .dashboard-value {
        font-size: 3rem;
        font-weight: bold;
        margin: 8px 0;
    }
    
    .dashboard-card .dashboard-icon {
        position: absolute;
        bottom: 16px;
        right: 16px;
        font-size: 2.2rem;
        opacity: 0.3;
    }
    
    .dashboard-actions {
        margin-top: 24px;
        margin-bottom: 24px;
        display: flex;
        gap: 16px;
        justify-content: end ;
    }
    @media (max-width: 950px) {
        .dashboard-actions {
            margin-top: 54px !important;
        }
    }
    @media (max-width: 577px) {
        .dashboard-actions {
            margin-top: 100px !important;
        }
    }

    @media (max-width: 450px) {
        .dashboard-actions {
            margin-top: 124px !important;
        }
    }
    
    .dashboard-btn {
        background: #b3e0ff;
        color: #222;
        border: none;
        border-radius: 8px;
        padding: 12px 32px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s;
    }
    .dashboard-btn:hover {
        background: #7fd0ff;
    }
    
    @media (max-width: 1100px) {
        .dashboard-row {
            flex-wrap: wrap;
            gap: 16px;
        }
        .dashboard-card {
            min-width: 45%;
            flex: 1 1 45%;
        }
        .dashboard-card1 {
            min-width: 45%;
            flex: 1 1 45%;
        }
    }
    
    @media (max-width: 430px) {
        .dashboard-row {
            flex-direction: column;
            gap: 16px;
        }
        .dashboard-card {
            min-width: 100%;
            width: 100%;
            margin: 0 auto;
        }
        .dashboard-card1 {
            min-width: 100%;
            width: 100%;
            margin: 0 auto;
        }
        .dashboard-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
    }   
    .dashboard-card1 {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        padding: 10px 28px;
        min-width: 260px;
        min-height: 0px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: 
            transform 0.2s cubic-bezier(.4,2,.6,1), 
            box-shadow 0.2s cubic-bezier(.4,2,.6,1) !important;
    }
    
    .dashboard-card1:hover {
        transform: scale(1.04) translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        cursor: pointer;
        z-index: 2;
    }
    
    .dashboard-card1 .dashboard-value {
        font-size: 3rem;
        font-weight: bold;
        margin: 8px 0;
    }
    
    .dashboard-card1 .dashboard-icon {
        position: absolute;
        bottom: 16px;
        right: 16px;
        font-size: 2.2rem;
        opacity: 0.3;
    }

    /* ================= ACTVITY row hover */
    .activitytable tr.activity-row {
        cursor: pointer;
        transition: 
            background 0.3s cubic-bezier(.4,0,.2,1), 
            color 0.2s, 
            box-shadow 0.3s cubic-bezier(.4,0,.2,1), 
            transform 0.2s cubic-bezier(.4,0,.2,1);
    }

    .activitytable tr.activity-row:hover td {
        background: linear-gradient(90deg, #aad0ff 0%, #e5f3fe 100%);
        color: #1565c0;
        box-shadow: 0 4px 24px 0 rgba(33,150,243,0.13);
        transform: scale(1.015);
        border-radius: 8px;
        position: relative;
        z-index: 1;
    }
    .activitytable tr.activity-row:active td {
        background: #90caf9;
        color: #0d47a1;
        box-shadow: 0 2px 8px 0 rgba(33,150,243,0.10);
        transform: scale(0.99);
    }

    .activitytable tr.activity-row-rejected td {
        background: linear-gradient(90deg, #ffd6d6 0%, #fff0f0 100%);
        color: #b71c1c;
    }
    .activitytable tr.activity-row-rejected:hover td {
        background: linear-gradient(90deg, #ff8a80 0%, #ffd6d6 100%);
        color: #b71c1c;
        box-shadow: 0 4px 24px 0 rgba(244,67,54,0.13);
        transform: scale(1.015);
        border-radius: 8px;
        position: relative;
        z-index: 1;
    }
    .activitytable tr.activity-row-rejected:active td {
        background: #ff5252;
        color: #fff;
        box-shadow: 0 2px 8px 0 rgba(244,67,54,0.10);
        transform: scale(0.99);
    }

    /* Animasi masuk untuk dashboard */
    .dashboard-container {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1);
    }
    .dashboard-container.animated {
        opacity: 1;
        transform: translateY(0);
    }
    .dashboard-row {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1);
    }
    .dashboard-row.animated {
        opacity: 1;
        transform: translateY(0);
    }
</style>


@php
    $currentUser = Auth::user();
    $hasAERole = false;
    if ($currentUser) {
        $hasAERole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->where('upcn_roles.role', 'AE')
            ->exists();
    }
@endphp
@if($hasAERole && ((!empty($upcn_ditolak_count) && $upcn_ditolak_count != 0) || (!empty($ucn_ditolak_count) && $ucn_ditolak_count != 0)))
    <div id="notif-container" 
        style="position: fixed;  top: 60px;  left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; gap: 10px; z-index: 9999;">
        
        @if(!empty($upcn_ditolak_count) && $upcn_ditolak_count != 0)
            <div class="notif-item" style="background: linear-gradient(135deg, rgb(255, 127, 127), rgb(255, 120, 120)); color: #fff;  padding: 15px 25px;  border-radius: 8px;  box-shadow: 0 4px 10px rgba(0,0,0,0.2);  font-family: Arial, sans-serif;  font-size: 16px;  font-weight: bold;  opacity: 0;  transform: translateY(-20px);  transition: opacity 0.5s ease, transform 0.5s ease;">
                🚨 Ada UPCN yang perlu direvisi
            </div>
        @endif

        @if(!empty($ucn_ditolak_count) && $ucn_ditolak_count != 0)
            <div class="notif-item" style="background: linear-gradient(135deg, rgb(255, 127, 127), rgb(255, 120, 120)); color: #fff;  padding: 15px 25px;  border-radius: 8px;  box-shadow: 0 4px 10px rgba(0,0,0,0.2);  font-family: Arial, sans-serif;  font-size: 16px;  font-weight: bold;  opacity: 0;  transform: translateY(-20px);  transition: opacity 0.5s ease, transform 0.5s ease;">
                🚨 Ada UCN yang perlu direvisi
            </div>
        @endif
    </div>
@endif

@php
    $currentUser = Auth::user();
    $hasAERole = false;
    if ($currentUser) {
        $hasAERole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->where('upcn_roles.role', 'AE')
            ->exists();
    }
@endphp
@if($hasAERole)
    <div class="dashboard-container">
        <div class="dashboard-actions">
            <a href="{{ url('cn/form-usulan-cn') }}" class="dashboard-btn" style="text-decoration: none; display: inline-block;">
                Buat UCN
            </a>
            <a href="{{ url('cn/form-pencairan-cn') }}" class="dashboard-btn" style="text-decoration: none; display: inline-block;">
                Buat UPCN
            </a>
        </div>

        {{-- CARD PARENT JIKA USER ADALAH AE --}}
        <div class="cardparent" style="display: flex; width: 100%; align-items: center; justify-content: center;">
            <div class="cardcontainer" style="width: 1280px; display: flex; flex-direction: column; justify-content: center; align-items: center;">

                {{-- row 1 --}}
                <div class="dashboard-row">
                    {{-- UCN Dibuat --}}
                    <a href="{{ url('cn/monitor-ucn') }}" style="text-decoration: none; color: inherit;">
                        <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #709fda 0%, #c5f0ff 100%);">
                            <div>UCN Dibuat</div>
                            <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                                <div class="dashboard-value">{{ $ucn_all_count }}</div>
                            </div>
                            <div class="dashboard-icon" style="opacity:0;"></div>
                            <img src="/assets/img/documents.png" 
                                 alt="Dokumen" 
                                 style="position: absolute; right: -5px; bottom: 0px; width: 60px; height: auto; transform: rotate(-18deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                        </div>
                    </a>
                    {{-- UCN Approval diproses --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #ffcf60 0%, #f17a40 100%);">
                        <div>UCN Approval Diproses</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $ucn_diproses_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/onprogress.png" 
                             alt="" 
                             style="position: absolute; right: -15px; bottom: -10px; width: 75px; height: auto; transform: rotate(-41deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                    {{-- UCN Approval Ditolak --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #F5B9B9 0%, #FF6464 100%);">
                        <div>UCN Approval Ditolak</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $ucn_ditolak_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/cross.png" 
                             alt="" 
                             style="position: absolute; right: 0px; bottom: 3px; width: 45px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                    {{-- UCN Disetujui --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #33A5A3 0%, #A2FFEB 100%);">
                        <div>UCN Disetujui</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $ucn_disetujui_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/check.png" 
                             alt="" 
                             style="position: absolute; right: -25px; bottom: -20px; width: 100px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                </div>

                {{-- row 2 --}}
                <div class="dashboard-row">
                    {{-- UPCN Dibuat --}}
                    <a href="{{ url('cn/monitor-upcn') }}" style="text-decoration: none; color: inherit;">
                        <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #709fda 0%, #c5f0ff 100%);">
                            <div>UPCN Dibuat</div>
                            <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                                <div class="dashboard-value">{{ $upcn_dibuat_count }}</div>
                            </div>
                            <div class="dashboard-icon" style="opacity:0;"></div>
                            <img src="/assets/img/documents.png" 
                                 alt="Dokumen" 
                                 style="position: absolute; right: -5px; bottom: 0px; width: 60px; height: auto; transform: rotate(-18deg); pointer-events: none; opacity: 0.6; z-index: 0;">
                        </div>
                    </a>
                    {{-- UPCN Approval diproses --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #ffcf60 0%, #f17a40 100%);">
                        <div>UPCN Approval Diproses</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $upcn_diproses_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/onprogress.png" 
                             alt="" 
                             style="position: absolute; right: -15px; bottom: -10px; width: 75px; height: auto; transform: rotate(-41deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                    {{-- UPCN Approval Ditolak --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #F5B9B9 0%, #FF6464 100%);">
                        <div>UPCN Approval Ditolak</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $upcn_ditolak_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/cross.png" 
                             alt="" 
                             style="position: absolute; right: 0px; bottom: 3px; width: 45px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                    {{-- UPCN Disetujui --}}
                    <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #33A5A3 0%, #A2FFEB 100%);">
                        <div>UPCN Disetujui</div>
                        <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="dashboard-value">{{ $upcn_disetujui_count }}</div>
                        </div>
                        <div class="dashboard-icon" style="opacity:0;"></div>
                        <img src="/assets/img/check.png" 
                             alt="" 
                             style="position: absolute; right: -25px; bottom: -20px; width: 100px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                    </div>
                </div>

            </div>
        </div>
@endif

{{-- user yang terdapat 2 : upcn dan ucn --}}
@php
    $currentUser = Auth::user();
    $hasdualAccess = false;
    if ($currentUser) {
        $hasdualAccess = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->whereIn('upcn_roles.role', ['AS', 'RAM', 'PE', 'SM', 'CGM'])
            ->exists();
    }
@endphp

{{-- UPCN ONLY ROLE WITHOUT UCN --}}
@php
    $currentUser = Auth::user();
    $has_UPCNONLY_ApproverRole = false;
    if ($currentUser) {
        $has_UPCNONLY_ApproverRole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->whereIn('upcn_roles.role', ['MS', 'SSO', 'AR', 'FAM'])
            ->exists();
    }
@endphp

{{-- UCN --}}
@php
    $currentUser = Auth::user();
    $hasUCNApproverRole = false;
    if ($currentUser) {
        $hasUCNApproverRole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->whereIn('upcn_roles.role', ['AS','AS', 'RAM', 'PE', 'SM', 'CGM'])
            ->exists();
    }
@endphp
@if($hasUCNApproverRole)
        {{-- CARD PARENT JIKA USER ADALAH APPROVER UCN --}}
        <div class="cardparent" style="display: flex; width: 100%; align-items: center; justify-content: center;">
          <div class="cardcontainer" style="width: 1280px; display: flex; flex-direction: column; justify-content: center; align-items: center;">

              {{-- row 1 --}}
              <div class="dashboard-row" style="margin-top: 30px;">
                  {{-- UCN Approval diproses --}}
                  <div class="dashboard-card blue{{ $UCN_counter_pending_by_current_role > 0 ? ' dashboard-pulse' : '' }}"  
                       style="position: relative; 
                              overflow: hidden; 
                              background: linear-gradient(245deg, #FFE7AF 0%, #FFEF60 84%);">
                    <div>UCN Perlu Persetujuan Anda</div>
                    <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                        <div class="dashboard-value{{ $UCN_counter_pending_by_current_role > 0 ? ' dashboard-pulse0' : '' }}">
                            {{ $UCN_counter_pending_by_current_role }}
                        </div>
                    </div>
                    <div class="dashboard-icon" style="opacity:0;"></div>
                    <img src="/assets/img/approvedoc.png" 
                         alt="" 
                         style="position: absolute; right: 1px; bottom: 0px; width: 59px; height: auto; transform: rotate(-25deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>
                  <style>
                    @keyframes dashboardPulse {
                        0% { box-shadow: 0 0 0 0 rgba(54,78,150, 0.6); }
                        70% { box-shadow: 0 0 0 10px rgba(54,78,150, 0); }
                        100% { box-shadow: 0 0 0 0 rgba(54,78,150, 0); }
                    }
                    .dashboard-pulse {
                        animation: dashboardPulse 2.2s infinite;
                        border-radius: 15px;
                    }
                  </style>
                  {{-- UCN Dibuat --}}
                  <a href="{{ url('cn/monitor-ucn') }}" style="text-decoration: none; color: inherit;">
                      <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #709fda 0%, #c5f0ff 100%);">
                          <div>Daftar UCN Dibuat</div>
                          <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                              <div class="dashboard-value">{{ $ucn_all_count }}</div>
                          </div>
                          <div class="dashboard-icon" style="opacity:0;"></div>
                          <img src="/assets/img/documents.png" 
                               alt="Dokumen" 
                               style="position: absolute; right: -5px; bottom: 0px; width: 60px; height: auto; transform: rotate(-18deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                      </div>
                  </a>
                  {{-- UCN Approval Ditolak --}}
                  <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #F5B9B9 0%, #FF6464 100%);">
                      <div>UCN Approval Ditolak</div>
                      <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                          <div class="dashboard-value">{{ $ucn_ditolak_count }}</div>
                      </div>
                      <div class="dashboard-icon" style="opacity:0;"></div>
                      <img src="/assets/img/cross.png" 
                           alt="" 
                           style="position: absolute; right: 0px; bottom: 3px; width: 45px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>
                  {{-- UCN Disetujui --}}
                  <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #33A5A3 0%, #A2FFEB 100%);">
                      <div>UCN Disetujui</div>
                      <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                          <div class="dashboard-value">{{ $ucn_disetujui_count }}</div>
                      </div>
                      <div class="dashboard-icon" style="opacity:0;"></div>
                      <img src="/assets/img/check.png" 
                           alt="" 
                           style="position: absolute; right: -25px; bottom: -20px; width: 100px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>
              </div>
          </div>
        </div>
@endif

{{-- UPCN --}}
@php
    $currentUser = Auth::user();
    $hasUPCNApproverRole = false;
    if ($currentUser) {
        $hasUPCNApproverRole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->whereIn('upcn_roles.role', ['AS', 'RAM', 'MS', 'SSO', 'AR', 'PE', 'SM', 'CGM', 'FAM'])
            ->exists();
    }
@endphp
@if($hasUPCNApproverRole)
        {{-- CARD PARENT JIKA USER ADALAH APPROVER UPCN --}}
        <div class="cardparent" style="display: flex; width: 100%; align-items: center; justify-content: center; margin-top: {{ isset($hasdualAccess) && $hasdualAccess ? '0' : '30px' }};">
          <div class="cardcontainer" style="width: 1280px; display: flex; flex-direction: column; justify-content: center; align-items: center;">

              {{-- row 2 --}}
              <div class="dashboard-row">
                  {{-- UPCN perlu persetujuan anda --}}
                  <div class="dashboard-card blue{{ $UPCN_counter_pending_by_current_role > 0 ? ' dashboard-pulse' : '' }}"  style="position: relative;  overflow: hidden;  background: linear-gradient(245deg, #FFE7AF 0%, #FFEF60 84%);">
                    <div>UPCN Perlu Persetujuan Anda</div>
                    <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                        <div class="dashboard-value">{{ $UPCN_counter_pending_by_current_role }}</div>
                    </div>
                    <div class="dashboard-icon" style="opacity:0;"></div>
                    <img src="/assets/img/approvedoc.png" 
                         alt="" 
                         style="position: absolute; right: 1px; bottom: 0px; width: 59px; height: auto; transform: rotate(-25deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>

                  {{-- UPCN Dibuat --}}
                  <a href="{{ url('cn/monitor-upcn') }}" style="text-decoration: none; color: inherit;">
                      <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #709fda 0%, #c5f0ff 100%);">
                          <div>UPCN Dibuat</div>
                          <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                              <div class="dashboard-value">{{ $upcn_dibuat_count }}</div>
                          </div>
                          <div class="dashboard-icon" style="opacity:0;"></div>
                          <img src="/assets/img/documents.png" 
                               alt="Dokumen" 
                               style="position: absolute; right: -5px; bottom: 0px; width: 60px; height: auto; transform: rotate(-18deg); pointer-events: none; opacity: 0.6; z-index: 0;">
                      </div>
                  </a>

                  {{-- UPCN Approval Ditolak --}}
                  <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(235deg, #F5B9B9 0%, #FF6464 100%);">
                      <div>UPCN Approval Ditolak</div>
                      <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                          <div class="dashboard-value">{{ $upcn_ditolak_count }}</div>
                      </div>
                      <div class="dashboard-icon" style="opacity:0;"></div>
                      <img src="/assets/img/cross.png" 
                           alt="" 
                           style="position: absolute; right: 0px; bottom: 3px; width: 45px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>
                  {{-- UPCN Disetujui --}}
                  <div class="dashboard-card blue" style="position: relative; overflow: hidden; background: linear-gradient(35deg, #33A5A3 0%, #A2FFEB 100%);">
                      <div>UPCN Disetujui</div>
                      <div class="dashboard-value" style="width: 100%; display: flex; align-items: center; justify-content: center;">
                          <div class="dashboard-value">{{ $upcn_disetujui_count }}</div>
                      </div>
                      <div class="dashboard-icon" style="opacity:0;"></div>
                      <img src="/assets/img/check.png" 
                           alt="" 
                           style="position: absolute; right: -25px; bottom: -20px; width: 100px; height: auto; transform: rotate(-10deg); pointer-events: none; opacity: 0.5; z-index: 0;">
                  </div>
              </div>
          </div>
        </div>
@endif
        <div style=" display: flex; flex-direction: column; justify-content: center; align-items: center; width: 100%; background: ; margin-bottom: 60px;">
            <div class="activity" style="border-radius: 30px; width: 1110px; height: 100%; background: #ffff; gap: 20px; display: flex; flex-direction: row; justify-content: center; align-items: ; padding: 10px;">      
                {{-- jika punya dual role, memunculkan 2 activity yaitu ucn dna upcn --}}
                @if($hasUCNApproverRole)
                <div class="activityparent" style="width: 50%; height: 400px; background: ; display: flex; flex-direction: column; align-items: center; padding:15px;">
                  <h6>RIWAYAT AKTIVITAS UCN</h6>
                  <div class="activitychild" style="flex:1; width:100%; overflow-y:auto; background: #E5F3FE; padding:10px; border-radius:20px; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
                  <table class="activitytable" style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #E5F3FE ; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #f7f8d4;">
                        </thead>
                        <tbody>
                           @forelse($ucn_activity as $activity)
                                @php $isRejected = strtolower($activity->status) === 'rejected'; @endphp
                                @if(strtolower($activity->status) !== 'pending')
                                {{-- <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;" onclick="window.location='{{ url('cn/detail-ucn/'.$activity->id) }}'">
                                    <td style="padding:5px;">
                                        No {{ $activity->no }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                    </td>
                                </tr> --}}
                                <tr class="activity-row ucn-activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" 
                                    data-url="{{ url('cn/tracking-ucn-approval/'.$activity->id) }}" 
                                    style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;">
                                    <td style="padding:5px;">
                                        No {{ $activity->no }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                    </td>
                                </tr>
                                @endif
                            @empty
                                <tr>
                                    <td style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>                    
                    <div style="padding-right: 20px;width:100%; height:10px; text-align:right; font-size:12px; color:#888;">
                      *Klik baris untuk melihat detail
                    </div>
                
                </div>

                <div class="activityparent" style="width: 50%; height: 400px; background: ; display: flex; flex-direction: column; align-items: center; padding:15px;">
                    <h6>RIWAYAT AKTIVITAS UPCN</h6>
                    <div class="activitychild" style="flex:1; width:100%; overflow-y:auto; background: #E5F3FE; padding:10px; border-radius:20px; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
                    <table class="activitytable" style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #E5F3FE ; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                      <thead style="background: #f7f8d4;">
                      </thead>
                      <tbody>
                        @forelse($upcn_activity as $activity)
                            @php $isRejected = strtolower($activity->status) === 'rejected'; @endphp
                            @if(strtolower($activity->status) !== 'pending')
                            {{-- <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;" onclick="window.location='{{ url('cn/tracking-upcn-approval/'.$activity->id) }}'">
                                <td style="padding:5px;">
                                    No {{ $activity->id }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                </td>
                            </tr> --}}
                            <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;">
                                <td style="padding:5px;">
                                    <a href="{{ url('cn/tracking-upcn-approval/'.$activity->id) }}" 
                                       style="display:block; text-decoration:none; color:inherit;">
                                        No {{ $activity->id }} {{ $activity->status }} oleh {{ $activity->role }} 
                                        pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                    </a>
                                </td>
                            </tr>                            
                            @endif
                        @empty
                            <tr>
                                <td style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                      </tbody>
                    </table>
                    </div>
                    <div style="padding-right: 20px;width:100%; height:10px; text-align:right; font-size:12px; color:#888;">
                      *Klik baris untuk melihat detail
                    </div>
                </div>
                @endif
                @if($hasAERole)
                <div class="activityparent" style="width: 50%; height: 400px; background: ; display: flex; flex-direction: column; align-items: center; padding:15px;">
                    <h6>RIWAYAT AKTIVITAS UCN</h6>
                    <div class="activitychild" style="flex:1; width:100%; overflow-y:auto; background: #E5F3FE; padding:10px; border-radius:20px; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
                    <table class="activitytable" style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #E5F3FE ; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                      <thead style="background: #f7f8d4;">
                          </thead>
                          <tbody>
                             @forelse($ucn_activity as $activity)
                                  @php $isRejected = strtolower($activity->status) === 'rejected'; @endphp
                                  @if(strtolower($activity->status) !== 'pending')
                                  {{-- <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;" 
                                  onclick="window.location='{{ url('cn/tracking-ucn-approval/'.$activity->id) }}'">
                                      <td style="padding:5px;">
                                          No {{ $activity->no }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                      </td>
                                  </tr> --}}
                                  <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" 
                                        style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;">
                                        <td style="padding:5px;">
                                            <a href="{{ url('cn/tracking-ucn-approval/'.$activity->id) }}" 
                                               style="display:block; width:100%; height:100%; text-decoration:none; color:inherit;">
                                                No {{ $activity->no }} {{ $activity->status }} 
                                                oleh {{ $activity->role }} 
                                                pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                            </a>
                                        </td>
                                  </tr>
                                  @endif
                              @empty
                                  <tr>
                                      <td style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                                  </tr>
                              @endforelse
                          </tbody>
                      </table>
                      </div>                    
                      <div style="padding-right: 20px;width:100%; height:10px; text-align:right; font-size:12px; color:#888;">
                        *Klik baris untuk melihat detail
                      </div>
                  
                  </div>
  
                  <div class="activityparent" style="width: 50%; height: 400px; background: ; display: flex; flex-direction: column; align-items: center; padding:15px;">
                      <h6>RIWAYAT AKTIVITAS UPCN</h6>
                      <div class="activitychild" style="flex:1; width:100%; overflow-y:auto; background: #E5F3FE; padding:10px; border-radius:20px; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
                      <table class="activitytable" style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #E5F3FE ; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                        <thead style="background: #f7f8d4;">
                        </thead>
                        <tbody>
                          @forelse($upcn_activity as $activity)
                              @php $isRejected = strtolower($activity->status) === 'rejected'; @endphp
                              @if(strtolower($activity->status) !== 'pending')
                              {{-- <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;" 
                              onclick="window.location='{{ url('cn/tracking-upcn-approval/'.$activity->id) }}'">
                                  <td style="padding:5px;">
                                      No {{ $activity->id }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                  </td>
                              </tr> --}}
                              <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" 
                              style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;">
                              <td style="padding:5px;">
                                  <a href="{{ url('cn/tracking-upcn-approval/'.$activity->id) }}" 
                                     style="display:block; width:100%; height:100%; text-decoration:none; color:inherit;">
                                      No {{ $activity->id }} {{ $activity->status }} 
                                      oleh {{ $activity->role }} 
                                      pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                  </a>
                              </td>
                              </tr>
                          
                              @endif
                          @empty
                              <tr>
                                  <td style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                              </tr>
                          @endforelse
                        </tbody>
                      </table>
  
                      </div>
                      <div style="padding-right: 20px;width:100%; height:10px; text-align:right; font-size:12px; color:#888;">
                        *Klik baris untuk melihat detail
                      </div>
                  </div>
                @endif
                @if($has_UPCNONLY_ApproverRole)
                <div class="activityparent" style="width: 97%; height: 400px; background: ; display: flex; flex-direction: column; align-items: center; padding:15px;">
                    <h6>RIWAYAT AKTIVITAS UPCN</h6>
                    <div class="activitychild" style="flex:1; width:100%; overflow-y:auto; background: #E5F3FE; padding:10px; border-radius:20px; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
                    <table class="activitytable" style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #E5F3FE ; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                      <thead style="background: #f7f8d4;">
                      </thead>
                      <tbody>
                        @forelse($upcn_activity as $activity)
                            @php $isRejected = strtolower($activity->status) === 'rejected'; @endphp
                            @if(strtolower($activity->status) !== 'pending')
                            {{-- <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" 
                               style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;" 
                                onclick="window.location='{{ url('cn/detail-upcn/'.$activity->id) }}'">
                                <td style="padding:5px;">
                                    No {{ $activity->id }} {{ $activity->status }} oleh {{ $activity->role }} pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                </td>
                            </tr> --}}
                            <tr class="activity-row{{ $isRejected ? ' activity-row-rejected' : '' }}" 
                            style="cursor:pointer; transition: background 0.2s, box-shadow 0.2s;">
                            <td style="padding:5px;">
                                <a href="{{ url('cn/detail-upcn/'.$activity->id) }}" 
                                   style="display:block; width:100%; height:100%; text-decoration:none; color:inherit;">
                                    No {{ $activity->id }} {{ $activity->status }} 
                                    oleh {{ $activity->role }} 
                                    pada {{ \Carbon\Carbon::parse($activity->action_date)->format('d/m/Y') }}
                                </a>
                            </td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                      </tbody>
                    </table>
                    </div>
                    <div style="padding-right: 20px;width:100%; height:10px; text-align:right; font-size:12px; color:#888;">
                      *Klik baris untuk melihat detail
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{--  --}}
{{-- ======================================== modal UCN Perlu Persetujuan =============================== --}}
<div id="modal-ucn-perlu-persetujuan" class="custom-modal-overlay" style="display:none;">
  <div class="custom-modal-content">
      <span id="closeModalBtn-ucn-perlu-persetujuan" class="custom-modal-close">&times;</span>
      <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
          <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
              <h4>UCN Perlu Persetujuan Anda</h4>
          </div>
          <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
              <thead style="background: #f7f8d4;">
                  <tr>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Pengajuan</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Pelanggan</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                  </tr>
              </thead>
              <tbody>
                  @php
                      $shownIdsDiproses = [];
                      $rowNumDiproses = 1;
                  @endphp
                  @forelse($UCNpendingbyROLE as $ucn)
                      @if(!in_array($ucn->id, $shownIdsDiproses))
                          <tr>
                              <td style="padding: 10px 8px;">{{ $rowNumDiproses++ }}</td>
                              <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($ucn->tanggal_pengajuan)->format('d-m-Y') }}</td>
                              <td style="padding: 10px 8px;">{{ $ucn->nama_pelanggan }}</td>
                              <td style="padding: 10px 8px;">{{ $ucn->penerima_nama }}</td>
                              <td style="padding: 10px 8px;">
                                  <a href="{{ url('cn/detail-ucn/'.$ucn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                              </td>
                          </tr>
                          @php $shownIdsDiproses[] = $ucn->id; @endphp
                      @endif
                  @empty
                      <tr>
                          <td colspan="5" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                      </tr>
                  @endforelse
              </tbody>
          </table>
      </div>
  </div>
</div>

{{-- ======================================== modal UPCN Perlu Persetujuan =============================== --}}
  <div id="modal-upcn-perlu-persetujuan" class="custom-modal-overlay" style="display:none;">
    <div class="custom-modal-content">
        <span id="closeModalBtn-upcn-diproses" class="custom-modal-close">&times;</span>
        <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
            <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                <h4>UPCN Perlu Persetujuan Anda</h4>
            </div>
            <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                <thead style="background: #f7f8d4;">
                    <tr>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Dibuat</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Outlet</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nominal CN</th>
                      <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $shownIdsDiprosesUPCN = [];
                        $rowNumDiprosesUPCN = 1;
                    @endphp
                    @forelse($UPCNpendingbyROLE as $upcn)
                        @if(!in_array($upcn->id, $shownIdsDiprosesUPCN))
                            <tr>
                                <td style="padding: 10px 8px;">{{ $rowNumDiprosesUPCN++ }}</td>
                                <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($upcn->tanggal_dibuat)->format('d-m-Y') }}</td>
                                <td style="padding: 10px 8px;">{{ $upcn->namaoutlet }}</td>
                                <td style="padding: 10px 8px;">{{ $upcn->penerima_nama }}</td>
                                <td style="padding: 10px 8px;">{{ $upcn->penerima_nominal_cn }}</td>
                                <td style="padding: 10px 8px;">
                                    <a href="{{ url('cn/detail-upcn/'.$upcn->id) }}" style="background: #f17a40; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                </td>
                            </tr>
                            @php $shownIdsDiprosesUPCN[] = $upcn->id; @endphp
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
  </div>
{{-- ======================================== modal UCN Diproses =============================== --}}
    <div id="modal-ucn-diproses" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-ucn-diproses" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UCN Menunggu Persetujuan</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #f7f8d4;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Pengajuan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Pelanggan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $shownIdsDiproses = [];
                            $rowNumDiproses = 1;
                        @endphp
                        @forelse($ucn_diproses as $ucn)
                            @if(!in_array($ucn->id, $shownIdsDiproses))
                                <tr>
                                    <td style="padding: 10px 8px;">{{ $rowNumDiproses++ }}</td>
                                    <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($ucn->tanggal_pengajuan)->format('d-m-Y') }}</td>
                                    <td style="padding: 10px 8px;">{{ $ucn->nama_pelanggan }}</td>
                                    <td style="padding: 10px 8px;">{{ $ucn->penerima_nama }}</td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/detail-ucn/'.$ucn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                    </td>
                                </tr>
                                @php $shownIdsDiproses[] = $ucn->id; @endphp
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{{-- ======================================== modal UCN ditolak =============================== --}}
    <div id="modal-ucn-ditolak" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-ucn-ditolak" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UCN Ditolak (Perlu Revisi)</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #ffd6d6;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Pengajuan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Pelanggan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Detail</th>
                            @if($hasAERole)
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                            @endif         
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ucn_ditolak as $i => $ucn)
                            <tr>
                                <td style="padding: 10px 8px;">{{ $i+1 }}</td>
                                <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($ucn->tanggal_pengajuan)->format('d-m-Y') }}</td>
                                <td style="padding: 10px 8px;">{{ $ucn->nama_pelanggan }}</td>
                                <td style="padding: 10px 8px;">{{ $ucn->penerima_nama }}</td>
                                <td style="padding: 10px 8px;">
                                    <a href="{{ url('cn/detail-ucn/'.$ucn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                </td>
                                @if($hasAERole)
                                <td style="padding: 10px 8px;">
                                    <a href="{{ url('cn/revise-ucn/'.$ucn->id) }}" style="background: #4CAF50; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Revisi</a>
                                </td>
                                @endif         
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{{-- ======================================== modal UCN Disetujui =============================== --}}
    <div id="modal-ucn-disetujui" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-ucn-disetujui" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UCN Disetujui</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #d4f8e8;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Pengajuan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Pelanggan</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Print</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $shownIds = [];
                            $rowNum = 1;
                        @endphp
                        @forelse($ucn_disetujui as $ucn)
                            @if(!in_array($ucn->id, $shownIds))
                                <tr>
                                    <td style="padding: 10px 8px;">{{ $rowNum++ }}</td>
                                    <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($ucn->tanggal_pengajuan)->format('d-m-Y') }}</td>
                                    <td style="padding: 10px 8px;">{{ $ucn->nama_pelanggan }}</td>
                                    <td style="padding: 10px 8px;">{{ $ucn->penerima_nama }}</td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/detail-ucn/'.$ucn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                    </td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/print-ucn/'.$ucn->id) }}" target="_blank" style="background: #4CAF50; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Print PDF</a>
                                    </td>
                                </tr>
                                @php $shownIds[] = $ucn->id; @endphp
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{{-- ======================================== modal UPCN Disetujui =============================== --}}
    <div id="modal-upcn-disetujui" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-upcn-disetujui" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UPCN Disetujui</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #d4f8e8;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Dibuat</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Outlet</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nominal CN</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Print</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $shownIds = [];
                            $rowNum = 1;
                        @endphp
                        @forelse($upcn_disetujui as $upcn)
                            @if(!in_array($upcn->id, $shownIds))
                                <tr>
                                    <td style="padding: 10px 8px;">{{ $rowNum++ }}</td>
                                    <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($upcn->tanggal_dibuat)->format('d-m-Y') }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->namaoutlet }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nama }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nominal_cn }}</td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/detail-upcn/'.$upcn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                    </td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/print-upcn/'.$upcn->id) }}" target="_blank" style="background: #4CAF50; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Print PDF</a>
                                    </td>
                                </tr>
                                @php $shownIds[] = $upcn->id; @endphp
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{{-- ======================================== modal UPCN ditolak =============================== --}}
    <div id="modal-upcn-ditolak" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-upcn-ditolak" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UPCN Ditolak</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #ffd6d6;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Dibuat</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Outlet</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nominal CN</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Detail</th>
                            @if($hasAERole)
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                            @endif         
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $shownIdsDitolak = [];
                            $rowNumDitolak = 1;
                        @endphp
                        @forelse($upcn_ditolak as $upcn)
                            @if(!in_array($upcn->id, $shownIdsDitolak))
                                <tr>
                                    <td style="padding: 10px 8px;">{{ $rowNumDitolak++ }}</td>
                                    <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($upcn->tanggal_dibuat)->format('d-m-Y') }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->namaoutlet }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nama }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nominal_cn }}</td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/detail-upcn/'.$upcn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                    </td>
                                    @if($hasAERole)
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/revise-upcn/'.$upcn->id) }}" style="background: #4CAF50; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Revisi</a>
                                    </td>
                                    @endif         
                                </tr>
                                @php $shownIdsDitolak[] = $upcn->id; @endphp
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
{{-- ======================================== modal UPCN Diproses =============================== --}}
    <div id="modal-upcn-diproses" class="custom-modal-overlay" style="display:none;">
        <div class="custom-modal-content">
            <span id="closeModalBtn-upcn-diproses" class="custom-modal-close">&times;</span>
            <div style="width: 100%; margin: 0 auto; padding: 0; overflow-y: auto; flex: 1; padding-right: 10px;">
                <div style="width: 100%; display: flex; justify-content: center; align-items: center; margin-bottom: 20px">
                    <h4>Daftar UPCN Menunggu Persetujuan</h4>
                </div>
                <table style="margin-bottom:20px; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <thead style="background: #f7f8d4;">
                        <tr>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">No</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Tanggal Dibuat</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nama Outlet</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Penerima Nama</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Nominal CN</th>
                            <th style="padding: 12px 8px; text-align: left; font-weight: bold;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $shownIdsDiproses = [];
                            $rowNumDiproses = 1;
                        @endphp
                        @forelse($upcn_diproses as $upcn)
                            @if(!in_array($upcn->id, $shownIdsDiproses))
                                <tr>
                                    <td style="padding: 10px 8px;">{{ $rowNumDiproses++ }}</td>
                                    <td style="padding: 10px 8px;">{{ \Carbon\Carbon::parse($upcn->tanggal_dibuat)->format('d-m-Y') }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->namaoutlet }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nama }}</td>
                                    <td style="padding: 10px 8px;">{{ $upcn->penerima_nominal_cn }}</td>
                                    <td style="padding: 10px 8px;">
                                        <a href="{{ url('cn/detail-upcn/'.$upcn->id) }}" style="background: #33A5A3; color: #fff; border: none; border-radius: 6px; padding: 6px 18px; cursor: pointer; text-decoration: none; display: inline-block;">Detail</a>
                                    </td>
                                </tr>
                                @php $shownIdsDiproses[] = $upcn->id; @endphp
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding: 12px;">(Data tidak ditemukan)</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@if(session('error'))
<!-- Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Peringatan</h5>
      </div>
      <div class="modal-body">
        {{ session('error') }}
      </div>
    </div>
  </div>
</div>
@endif




{{-- /* ============================================ UCN diproses ===============================  */ --}}
<style>
    @media (max-width: 1100px) {
      .activity{
        width: 95% !important;
      }
  }
  @media (max-width: 650px) {
    .activity{
      flex-direction: column !important;
      align-items: center;
    }
    .activityparent{
      width: 90% !important;
      
    }
  }


  @media (max-width: 1100px) {
    .cardcontainer {
      flex-direction: row !important;
      gap: 5%;
    }
  }

  @media (max-width: 400px) {
    .cardcontainer {
      flex-direction: column !important;
      gap: 0%;
    }
  }

 .custom-modal-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.25);
  z-index: 9999;
  display: flex;
  /* align-items: center; */
  justify-content: center;
  padding-top: 7%;
 }
 .test{
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.25);
  z-index: 9999;
  display: flex;
  /* align-items: center; */
  justify-content: center;
  padding-top: 7%;
 }

 .custom-modal-content {
   background: #fff;
   border-radius: 24px;
   width: 80vw;
   padding: 60px 24px 32px 24px;
   box-shadow: 0 8px 32px rgba(0,0,0,0.18);
   position: relative;
   animation: modalPop 0.25s cubic-bezier(.4,2,.6,1);
   max-height: 80vh;
   display: flex;
   flex-direction: column;
 }
 
 @keyframes modalPop {
   0% { transform: scale(0.8); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }
  
  .custom-modal-close {
    position: absolute;
    top: 16px; right: 24px;
    font-size: 2rem;
    color: #888;
    cursor: pointer;
    transition: color 0.2s;
  }
  .custom-modal-close:hover {
    color: #f17a40;
  }
 
  .custom-modal-content > div::-webkit-scrollbar {
  width: 8px;
 }
 
 .custom-modal-content > div::-webkit-scrollbar-track {
   background: #f1f1f1;
   border-radius: 4px;
 }
 
 .custom-modal-content > div::-webkit-scrollbar-thumb {
   background: #33A5A3;
   border-radius: 4px;
 }
 
 .custom-modal-content > div::-webkit-scrollbar-thumb:hover {
   background: #2a8482;
 }
  
</style>



{{-- ============================ klik utk modal UCN diproses ===============--}}
<script>

document.addEventListener("DOMContentLoaded", function () {
    var errorModal = new bootstrap.Modal(document.getElementById('errorModal'), {
      backdrop: 'static',
      keyboard: false
    });
    errorModal.show();

    // otomatis tutup setelah 2 detik
    setTimeout(function () {
      errorModal.hide();
    }, 2000);
  });


document.addEventListener("DOMContentLoaded", function () {
    let notifItems = document.querySelectorAll('#notif-container .notif-item');

    notifItems.forEach((notif, index) => {
        // Tunda sedikit supaya animasi muncul bergantian
        setTimeout(() => {
            notif.style.opacity = "1";
            notif.style.transform = "translateY(0)";
        }, 200 * index); // delay berdasarkan urutan

        // Sembunyikan lagi setelah 3 detik
        setTimeout(() => {
            notif.style.opacity = "0";
            notif.style.transform = "translateY(-20px)";
            setTimeout(() => notif.remove(), 500);
        }, 3000 + (200 * index)); // delay juga saat keluar
    });
});

document.addEventListener('DOMContentLoaded', function() {
  // Helper function
  function setupModal(cardText, modalId, closeBtnId) {
    document.querySelectorAll('.dashboard-card').forEach(function(card) {
      if (card.textContent.trim().includes(cardText)) {
        card.addEventListener('click', function() {
          document.getElementById(modalId).style.display = 'flex';
        });
        card.style.cursor = 'pointer';
      }
    });
    document.getElementById(closeBtnId).onclick = function() {
      document.getElementById(modalId).style.display = 'none';
    };
    document.getElementById(modalId).onclick = function(e) {
      if (e.target === this) {
        this.style.display = 'none';
      }
    };
  }

  // Row 1
  setupModal('UCN Perlu Persetujuan Anda', 'modal-ucn-perlu-persetujuan', 'closeModalBtn-ucn-perlu-persetujuan');
  setupModal('UCN Approval Diproses', 'modal-ucn-diproses', 'closeModalBtn-ucn-diproses');
  setupModal('UCN Approval Ditolak', 'modal-ucn-ditolak', 'closeModalBtn-ucn-ditolak');
  setupModal('UCN Disetujui', 'modal-ucn-disetujui', 'closeModalBtn-ucn-disetujui');
  // Row 2
  setupModal('UPCN Approval Diproses', 'modal-upcn-diproses', 'closeModalBtn-upcn-diproses');
  setupModal('UPCN Approval Ditolak', 'modal-upcn-ditolak', 'closeModalBtn-upcn-ditolak');
  setupModal('UPCN Disetujui', 'modal-upcn-disetujui', 'closeModalBtn-upcn-disetujui');
  setupModal('UPCN Perlu Persetujuan Anda', 'modal-upcn-perlu-persetujuan', 'closeModalBtn-upcn-diproses');

  // Animasi container
  const container = document.querySelector('.dashboard-container');
  if (container) {
    setTimeout(() => {
      container.classList.add('animated');
    }, 100); // delay sedikit agar smooth
  }

  // Animasi row satu per satu
  const rows = document.querySelectorAll('.dashboard-row');
  rows.forEach((row, i) => {
    setTimeout(() => {
      row.classList.add('animated');
    }, 400 + i * 200); // delay bertahap
  });

  // Animasi card satu per satu
  const cards = document.querySelectorAll('.dashboard-card, .dashboard-card1');
  cards.forEach((card, i) => {
    setTimeout(() => {
      card.classList.add('animated');
    }, 700 + i * 120); // delay bertahap
  });
});


// fungsi klik di activity ucn
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ucn-activity-row').forEach(function (row) {
        row.addEventListener('click', function () {
            let url = this.dataset.url;
            if (url) {
                window.location.href = url;
            }
        });
    });
});
</script>
 

 
