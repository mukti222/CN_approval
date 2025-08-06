@extends('master')
{{-- @section('content') --}}
@section('content')

{{-- new container --}}
<div class="container py-5 ucntracking" style="padding-bottom: 0px !important;  width: 900px !important;">
  <div class="row">
    <div class="col-md-12 col-lg-12">
      <div id="tracking-pre"></div>
      <div id="tracking">
        <div class="tracking-list">
          {{-- trackinglist --}}
          @foreach($steps as $step)
            @if($step['status'] == 'approved')
              @php
                $isLastApproval = false;
                if (strpos(strtolower($step['label']), 'cgm') !== false || 
                    strpos(strtolower($step['desc']), 'cgm') !== false) {
                  $isLastApproval = true;
                }
              @endphp
              <div class="tracking-item {{ $isLastApproval ? 'last-approval' : '' }}">
                <div class="tracking-date">
                  <span>
                    {{ $step['date'] ? $step['date']->format('d M Y, H:i') : '' }}
                  </span>
                </div>
                <div class="tracking-icon status-intransit {{ $isLastApproval ? 'last-approval-icon' : '' }}">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
                <style>
                  .last-approval-content {
                    /* background: linear-gradient(90deg, #c6ffdd 0%, #fbd786 100%); */
                    background: linear-gradient(90deg, #c6ffdd 0%, #00ff6424 100%);
                    /* Modern soft green-yellow gradient, similar to #9fff963d */
                    border-radius: 20px !important;
                  }
                  .badge-approval-complete {
                    /* background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%); */
                    /* background: linear-gradient(90deg, #9cffbd57 0%, #a1ffaf 100%); */
                    color: #00ba0d !important;
                    background: #ffff;
                    font-size: 11px;
                    border-radius: 8px;
                    padding: 2px 10px;
                    font-weight: bold;
                    margin-left: 8px;
                    display: inline-flex;
                    align-items: center;
                    box-shadow: 0 2px 8px rgba(67,233,123,0.10);
                    letter-spacing: 0.5px;
                  }
                  .badge-approval-complete i {
                    margin-right: 5px;
                    font-size: 1rem;
                  }
                  @media (max-width: 500px) {
                    .approved-icon-badge,
                    .approved-icon-badge i {
                      font-size: 1.5rem !important;
                    }
                    .badge-approval-complete {
                      font-size: 0.85rem !important;
                      padding: 2px 7px !important;
                    }
                  }
                </style>
                <div class="tracking-content {{ $isLastApproval ? 'last-approval-content' : '' }}" style="gap:80px; display: flex; flex-direction: row;">
                  <div style="width: 30%;">
                    {{ $step['label'] }} 
                    @if($step['desc'])
                      <span>
                        {{ $step['desc'] }}
                      </span>
                    @endif
                  </div>
                  <div style="display: flex;justify-content: center;align-items: center;">
                    <div class="tracking-date1" style="display: flex; justify-content: center; align-items: center;  flex-direction: column;">
                      <span class="approved-icon-badge {{ $isLastApproval ? 'last-approval-badge' : '' }}" style="color: #00ba0d; font-size: 2.5rem;">
                        <i class="fas fa-check-circle {{ $isLastApproval ? 'last-approval-icon' : '' }}" style="color: #00ba0d; font-size: 2.5rem;"></i>
                      </span>
                      <div style="display: flex; flex-direction: row; align-items: center; margin-top: 4px;">
                        {{-- @if (!empty($step['duration_badge']))
                          <span class="badge-duration {{ $isLastApproval ? 'last-approval-duration' : '' }}" style="background: #e9f8ea; color: #00ba0d; font-size: 11px; border-radius: 8px; padding: 2px 8px; font-weight: bold;">
                            {{ $step['duration_badge'] }}
                          </span>
                        @endif --}}
                        @if (!empty($step['duration_badge_formatted']))
                         <span class="badge-duration {{ $isLastApproval ? 'last-approval-duration' : '' }}" style="background: #e9f8ea; color: #00ba0d; font-size: 11px; border-radius: 8px; padding: 2px 8px; font-weight: bold;">
                          {{ $step['duration_badge_formatted'] }}
                         </span>
                        @endif                      
                      </div>
                    </div>
                  </div>
                  @if($isLastApproval)
                  <div style="display: flex; justify-content: center; align-items: center;">
                    <span class="badge-approval-complete" style="    padding: 15px;border-radius: 15px; display: flex; margin-left: 30px;">
                      Approval Complete
                    </span>
                  </div>
                  @endif
                  @if($step['label'] === 'SUBMITTED')
                  <div class='buttondetail' style="margin-left: 10%; display: flex; justify-content: center; /* Horizontal center */ align-items: center;      /* Vertical center */">
                    <a href="{{ url('cn/detail-ucn/' . $id_ucn) }}" 
                       class="btn btn-success lihat-detail-btn" 
                       style="border-radius: 8px; background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%); color: #222; font-weight: 600; box-shadow: 0 2px 8px rgba(67,233,123,0.15); border: none; padding: 8px 20px; transition: background 0.3s;">
                      Lihat Detail
                    </a>
                    <style>
                      @media (max-width: 500px) {
                        .lihat-detail-btn {
                          padding: 3px 11px !important;
                          font-size: 0.85rem !important;
                        }
                      }
                    </style>
                  </div>
                  @endif
                </div>
              </div>

            @elseif($step['status'] == 'rejected')
              <div class="tracking-item" style="border-left: 4px solid #e53935;">
                <div class="tracking-date">
                  <span>
                    {{ $step['date'] ? $step['date']->format('d M Y, H:i') : '' }}
                  </span>
                </div>
                {{-- <div class="tracking-icon status-intransit" style="color: #e53935;">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div> --}}
                @if(isset($step['is_current']) && $step['is_current'])
                <div class="tracking-icon status-current blinker" style="color: #e53935;">
                  {{-- <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg> --}}
                </div>
                @else
                {{-- <div class="tracking-icon status-intransit" style="color: #e53935;"> --}}
                <div class="tracking-icon status-current blinker" style="color: #e53935;">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
                @endif

                {{-- @endif --}}
                <div class="tracking-content" style=" border-radius: 20px !important; background-color: #e57373; color: #fff;gap:40%; display: flex; flex-direction: row;">
                  <div style="width: 30%;">
                    {{ $step['label'] }} 
                    @if($step['desc'])
                      <span>{{ $step['desc'] }}</span>
                    @endif
                  </div>
                  {{-- <div style="display: flex;justify-content: center;align-items: center;">
                  </div> --}}
                  <div class='buttonrevise' style="gap: 10px;margin-left: 10%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                    <a class='button-in-reject-section' href="{{ url('cn/detail-ucn/' . $id_ucn) }}" 
                       class="btn " 
                       style="background-color: white; border-radius: 8px; color: red; font-weight: 600; box-shadow: 0 2px 8px rgba(67,233,123,0.15); border: none; padding: 8px 20px; transition: background 0.3s;">
                       Detail
                    </a>
                    {{-- <a class='button-in-reject-section' href="{{ url('cn/detail-ucn/' . $id_ucn) }}" 
                        class="btn " 
                        style="background-color: white; border-radius: 8px; color: red; font-weight: 600; box-shadow: 0 2px 8px rgba(67,233,123,0.15); border: none; padding: 8px 20px; transition: background 0.3s;">
                       Revise
                    </a> --}}
                  </div>
                </div>
              </div>
            @elseif($step['status'] == 'pending')
              <div class="tracking-item-pending waiting">
                @if(isset($step['is_current']) && $step['is_current'])
                  <div class="tracking-icon-pending status-current blinker">
                    <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                  </div>
                @else
                  <div class="tracking-icon-pending status-intransit">
                    <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                  </div>
                @endif
                <div class="tracking-content" style="gap:80px; display: flex; flex-direction: row;">
                  <div style="width: 30%;">
                    {{ $step['label'] }}
                    @if($step['desc'])
                      <span>{{ $step['desc'] }}</span>
                    @endif
                  </div>
                  <div style="display: flex;justify-content: center;align-items: center;">
                    <div class="tracking-date1">
                      <span>
                        {{ $step['date'] ? \Carbon\Carbon::parse($step['date'])->locale('id')->isoFormat('dddd, D MMMM Y, HH:mm') : '' }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            @elseif($step['status'] == 'next_approval')
              <div class="tracking-item-pending">
                <div class="tracking-icon status-intransit">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
                <div class="tracking-content" style="gap:80px; display: flex; flex-direction: row;">
                  <div style="width: 70%;">
                    {{ $step['label'] }}
                    @if($step['desc'])
                      <span>{{ $step['desc'] }}</span>
                    @endif
                  </div>
                  <div style="display: flex;justify-content: center;align-items: center;">
                    <div class="tracking-date1">
                      <span>
                        {{ $step['date'] ? \Carbon\Carbon::parse($step['date'])->locale('id')->isoFormat('dddd, D MMMM Y, HH:mm') : '' }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Summary Section -->
<div class="container py-3" style="margin-bottom: 200px;">
  <div class="row">
    <div class="col-md-12 col-lg-12">
              <div class="summary-section">
          <h5><b>SUMMARY</b></h5>
          
          <!-- Total Duration Card -->
          @if($total_duration)
            <div class="total-duration-card" style="background: #f8f9fa; border: 2px solid #00ba0d; border-radius: 12px; padding: 20px; margin-bottom: 20px; text-align: center;">
              <h6 style="color: #00ba0d; font-weight: bold; margin-bottom: 10px;">
                <i class="fas fa-clock"></i> Total Waktu Proses Approval
              </h6>
              <div style="font-size: 18px; font-weight: 600; color: #333;">
                @php
                  $months = $total_duration->m;
                  $days = $total_duration->d;
                  $hours = $total_duration->h;
                  $minutes = $total_duration->i;
                  
                  $total_text = '';
                  if ($months > 0) $total_text .= $months . ' bulan ';
                  if ($days > 0) $total_text .= $days . ' hari ';
                  if ($hours > 0) $total_text .= $hours . ' jam ';
                  if ($minutes > 0) $total_text .= $minutes . ' menit';
                  $total_text = trim($total_text);
                  if (empty($total_text)) $total_text = '0 menit';
                @endphp
                {{ $total_text }}
              </div>
              <div style="font-size: 14px; color: #666; margin-top: 8px;">
                Dari: {{ $ae_action_date ? $ae_action_date->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-' }}
                <br>
                Sampai: {{ $last_approved_date ? $last_approved_date->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-' }}
              </div>
            </div>
                    @endif
          
          <!-- Detail Waktu per Proses -->
          <div class="process-duration-section" style="margin-bottom: 20px;">
            <h6 style="color: #333; font-weight: bold; margin-bottom: 15px; border-bottom: 2px solid #00ba0d; padding-bottom: 5px;">
              Detail Waktu per Proses:
            </h6>
            <div class="process-list">
              @php
                $prev_role = null;
                $prev_action_date = null;
                $process_count = 0;
              @endphp
              @foreach($summary as $i => $item)
                @if($i == 0)
                  @php
                    $prev_role = $item['role'];
                    $prev_action_date = $item['to'];
                  @endphp
                  @continue
                @endif
                @php
                  $process_count++;
                  $duration = $item['duration'];
                  $duration_text = '';
                  if ($duration) {
                    $months = $duration->m;
                    $days = $duration->d;
                    $hours = $duration->h;
                    $minutes = $duration->i;
                    
                    if ($months > 0) $duration_text .= $months . ' bulan ';
                    if ($days > 0) $duration_text .= $days . ' hari ';
                    if ($hours > 0) $duration_text .= $hours . ' jam ';
                    if ($minutes > 0) $duration_text .= $minutes . ' menit';
                    $duration_text = trim($duration_text);
                    if (empty($duration_text)) $duration_text = '0 menit';
                  }
                  
                  // Ekstrak role dari nama user (ambil bagian setelah underscore)
                  $prev_role_clean = explode('_', $prev_role)[1] ?? $prev_role;
                  $current_role_clean = explode('_', $item['role'])[1] ?? $item['role'];
                @endphp
                <div class="process-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px dotted #ddd;">
                  <div style="color: #333; font-weight: 500;">
                    @if($prev_role_clean == 'AE')
                      Submitted by {{ $prev_role_clean }} to Approved by {{ $current_role_clean }}:
                    @else
                      Approved by {{ $prev_role_clean }} to Approved by {{ $current_role_clean }}:
                    @endif
                  </div>
                  <div class="process-item-duration" style="color: #00ba0d; font-weight: bold; font-size: 14px;">
                    {{ $duration_text }}
                  </div>
                </div>
                @php
                  $prev_role = $item['role'];
                  $prev_action_date = $item['to'];
                @endphp
              @endforeach
            </div>
          </div>
          
      </div>
    </div>
  </div>
</div>
  <style>
    @media (max-width: 415px) {
      .button-in-reject-section {
        width: 108px !important;
        padding: 4px 12px !important;
        gap: 40% !important;
      }
    }


    @media (max-width: 600px) {
      .tracking-content {
        gap: 40px !important;
      }
      .buttondetail {
        margin-left: 0% !important;
      }
    }
    @media (max-width: 400px) {
      .tracking-content {
        gap: 30px !important;
      }
      .buttondetail {
        margin-left: 0% !important;
      }
    }


    @media (max-width: 700px) {
      .ucntracking {
        padding-top: 120px !important;
      }
    }

    @media (max-width: 450px) {
      .process-item {
        font-size: 11px;
      }
      .process-item-duration{
        font-size: 11px !important;
      }
    }

    .button-in-reject-section{
      width: 160px;
      font-size: 13px !important;
    }
    .tracking-detail {
    padding: 3rem 0;
  }
  #tracking {
    margin-bottom: 1rem;
  }
  [class*="tracking-status-"] p {
    margin: 0;
    font-size: 1.1rem;
    color: #fff;
    text-transform: uppercase;
    text-align: center;
  }
  [class*="tracking-status-"] {
    padding: 1.6rem 0;
  }
  .tracking-list {
    background-color: white;
    border-radius: 30px;
    padding-left: 30px;
  }
  .tracking-item {
    border-left: 4px solid #00ba0d;
    position: relative;
    padding: 1rem 3rem 1rem 3rem;
    font-size: 0.9rem;
    margin-left: 3rem;
    min-height: 5rem;
  }
  @media (max-width: 500px) {
    .tracking-item {
      padding: 1rem 1rem 18px 1.2rem !important;
    }
    .tracking-item-pending{
      padding: 1rem 1rem 18px 1.2rem !important;

    }
  }
  @media (max-width: 600px) {
    .tracking-item {
      margin-left: 0px !important;
    }
  }
  .tracking-item:last-child {
    /* padding-bottom: 4rem; */
  }
  .tracking-item .tracking-date {
    margin-bottom: 0.5rem;
  }
  .tracking-item .tracking-date span {
    color: #888;
    font-size: 85%;
    padding-left: 0.4rem;
  }
  .tracking-item .tracking-content {
    padding: 0.5rem 0.8rem;
    background-color: #f4f4f4;
    border-radius: 0.5rem;
  }
  .tracking-item .tracking-content span {
    display: block;
    color: black;
    font-size: 13px;
  }
  @media (max-width: 500px) {
    .tracking-item .tracking-content span {
      font-size: 8px !important;
      /* background-color: #e6ffe6; */
    }
    
  }

  
  .tracking-item .tracking-icon {
    position: absolute;
    left: -0.7rem;
    top: 50%;
    transform: translateY(-50%);
    width: 1.1rem;
    
    height: 1.1rem;
    text-align: center;
    border-radius: 50%;
    font-size: 1.1rem;
    background-color: #fff;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .tracking-item-pending {
    border-left: 4px solid #d6d6d6;
    position: relative;
    /* padding: 2rem 1.5rem 0.5rem 2.5rem; */
    padding: 2rem 1.5rem 1.5rem 2.5rem;
    font-size: 0.9rem;
    margin-left: 3rem;
    min-height: 5rem;
  }
  @media (max-width: 700px) {
    .tracking-item-pending {
      margin-left: 0px !important;
    }
  }
  .tracking-item-pending:last-child {
    /* padding-bottom: 4rem; */
  }
  .tracking-item-pending .tracking-date {
    margin-bottom: 0.5rem;
  }
  .tracking-item-pending .tracking-date span {
    color: #888;
    font-size: 85%;
    padding-left: 0.4rem;
  }
  
  .tracking-date1 {
    color: #888;
    font-size: 85%;
  }
  .tracking-item-pending .tracking-content {
    padding: 0.5rem 0.8rem;
    background-color: #f4f4f4;
    border-radius: 0.5rem;
  }
  .tracking-item-pending .tracking-content span {
    display: block;
    color: #767676;
    font-size: 13px;
  }
  .tracking-item-pending .tracking-icon {
    position: absolute;
    left: -0.7rem;
    top: 50%;
    transform: translateY(-50%);
    width: 1.1rem;
    height: 1.1rem;
    text-align: center;
    border-radius: 50%;
    font-size: 1.1rem;
    color: #d6d6d6;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .tracking-item-pending .tracking-content {
    font-weight: 600;
    font-size: 17px;
  }
  @media (max-width: 500px) {
    .tracking-item-pending .tracking-content {
      font-size: 10px !important;
    }
  }
  
  .tracking-item .tracking-icon.status-current {
    width: 1.9rem;
    height: 1.9rem;
    left: -1.1rem;
  }
  .tracking-item .tracking-icon.status-intransit {
    color: #00ba0d;
    font-size: 0.6rem;
  }
  .tracking-item .tracking-icon.status-current {
    color: #00ba0d;
    font-size: 0.6rem;
  }
  
  .tracking-item-pending .tracking-icon.status-current {
    color: #ffe066 !important;
    font-size: 0.6rem;
  }
  @media (min-width: 992px) {
    .tracking-item {
      margin-left: 10rem;
    }

    /* ini renew */
    /* .tracking-item .tracking-date {
      position: absolute;
      left: -10rem;
      top: 2.5rem;
      width: 7.5rem;
      text-align: right;
    } */

    /* old */
    .tracking-item .tracking-date {
      position: absolute;
      left: -10rem;
      width: 7.5rem;
      text-align: right;
      top: 4.3rem;

    }
    .tracking-item .tracking-date span {
      display: block;
    }
    .tracking-item .tracking-content {
      padding: 0;
      background-color: transparent;
    }
  
    .tracking-item-pending {
      margin-left: 10rem;
    }
    /* renew */
    /* .tracking-item-pending .tracking-date {
      position: absolute;
      left: -10rem;
      width: 7.5rem;
      text-align: right;
      top: 2.5rem;
    } */
     /* old */
    .tracking-item-pending .tracking-date {
      position: absolute;
      left: -10rem;
      width: 7.5rem;
      text-align: right;
      /* top: 3.7rem; */
    }
    .tracking-item-pending .tracking-date span {
      display: block;
    }
    .tracking-item-pending .tracking-content {
      padding: 0;
      background-color: transparent;
    }
  }
  
  .tracking-item .tracking-content {
    font-weight: 600;
    font-size: 17px;
  }
  @media (max-width: 500px) {
    .tracking-item .tracking-content {
      font-size: 12px !important;
    }
  }

  .tracking-icon-pending {
   left: -0.86rem;
    width: 20px;
    height: auto;
    position: absolute;
    color: #ffe066;

    /* left: -0.7rem; */
    top: 50%;
    transform: translateY(-50%);
    /* width: 1.1rem; */
    /* height: 1.1rem; */
    text-align: center;
    border-radius: 50%;
    font-size: 1.1rem;
    background-color: #fff;
    /* color: #fff; */
    display: flex;
    align-items: center;
    justify-content: center;
}
  
  .blinker {
    border: 4px solid #e9f8ea;
    animation: blink 1s;
    animation-iteration-count: infinite;
  }
  @keyframes blink { 50% { border-color:#fff ; }  }
  .tracking-content{
    width: 200px;
  }

  /* Untuk garis dan bulatan kuning pada waiting/pending */
  .tracking-item-pending.waiting {
      border-left: 4px solid #ffe066 !important; /* kuning */
  }
  .tracking-item-pending.waiting .tracking-icon {
      color: #ffe066 !important; /* kuning */
  }
  .tracking-content{
    padding: 20px !important;
    width: 100%;
  }

  /* Summary Section Styling */
  .summary-section {
    border-radius: 30px;
    background: white;
    padding: 20px;
    margin-top: 20px;
  }
  
  .summary-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .summary-item {
    padding: 8px 0;
    border-bottom: 1px solid rgba(0,0,0,0.1);
  }
  
  .summary-item:last-child {
    border-bottom: none;
  }

  </style>
@endsection
              



