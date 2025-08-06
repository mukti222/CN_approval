@extends('master')
{{-- @section('content') --}}
@section('content')
{{-- <div class="container" style="padding-top:30px; padding-bottom:30px; height:1000px;">
    <h4>Tracking approval ucn no : {{ $ucn->no_ucn ?? '-' }}</h4>
    <div style="margin-left: 40px;">
        @foreach($steps as $step)
            <div style="display: flex; align-items: flex-start; margin-bottom: 16px;">
                <div style="width: 32px; text-align: center;">
                    @if($step['status'] == 'approved')
                        <div style="width: 24px; height: 24px; background: #ccc; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #4caf50; font-size: 18px;">&#10003;</span>
                        </div>
                    @elseif($step['status'] == 'rejected')
                        <div style="width: 24px; height: 24px; background: #ccc; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #e53935; font-size: 18px;">&#10007;</span>
                        </div>
                    @else
                        <div style="width: 24px; height: 24px; background: #ccc; border-radius: 6px;"></div>
                    @endif
                    @if(!$loop->last)
                        <div style="width: 2px; height: 40px; background: 
                            @if($step['status']=='approved') #90ee90
                            @elseif($step['status']=='rejected') #e57373
                            @else #ccc
                            @endif; margin: 0 auto;">
                        </div>
                    @endif
                </div>
                <div style="margin-left: 12px;">
                    @if($step['status'] == 'approved')
                        <div style="background: #90ee90; border-radius: 12px; padding: 12px 20px; min-width: 220px;">
                            <b>{{ $step['label'] }}</b><br>
                            {{ $step['date'] ? $step['date']->format('d/m/Y H:i') : '' }}<br>
                            {{ $step['desc'] }}
                        </div>
                    @elseif($step['status'] == 'rejected')
                        <div style="background: #e57373; color: #fff; border-radius: 12px; padding: 12px 20px; min-width: 220px;">
                            <b>{{ $step['label'] }}</b><br>
                            {{ $step['date'] ? $step['date']->format('d/m/Y H:i') : '' }}<br>
                            {{ $step['desc'] }}
                        </div>
                    @elseif($step['status'] == 'pending')
                        <div style="background: #ffe066; border-radius: 12px; padding: 12px 20px; min-width: 220px;">
                            <b>{{ $step['label'] }}</b>
                        </div>
                    @else
                        <div style="background: #e0e0e0; border-radius: 12px; padding: 12px 20px; min-width: 220px;">
                            <b>{{ $step['label'] }}</b>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div style="margin-top: 40px; background: #90ee90; border-radius: 12px; padding: 20px;">
        <b>SUMMARY</b>
        <ul>
            @foreach($summary as $item)
                <li>
                    {{ $item['role'] }}: 
                    @if($item['duration'])
                        {{ $item['duration']->d }} hari {{ $item['duration']->h }} jam {{ $item['duration']->i }} menit
                    @else
                        -
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div> --}}



{{-- new container --}}
<div class="container py-5">
  <div class="row">
    <div class="col-md-12 col-lg-12">
      <div id="tracking-pre"></div>
      <div id="tracking">
        <div class="tracking-list">
          @foreach($steps as $step)
            @if($step['status'] == 'approved')
              <div class="tracking-item">
                <div class="tracking-date" style="display: flex; justify-content: center; align-items: center;">
                  <span style="color: #00ba0d; font-size: 2.5rem;">
                    <i class="fas fa-check-circle" style="color: #00ba0d; font-size: 2.5rem;"></i>
                  </span>
                </div>
                <div class="tracking-icon status-intransit">
                {{-- <div class="tracking-icon status-current blinker"> --}}
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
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
                  @if($step['label'] === 'SUBMITTED')
                  <div class='buttondetail' style="margin-left: 10%;">
                    <a href="{{ url('cn/detail-ucn/' . $id_ucn) }}" 
                       class="btn btn-success" 
                       style="border-radius: 8px; background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%); color: #222; font-weight: 600; box-shadow: 0 2px 8px rgba(67,233,123,0.15); border: none; padding: 8px 20px; transition: background 0.3s;">
                      Lihat Detail
                    </a>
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
                <div class="tracking-icon status-intransit" style="color: #e53935;">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
                <div class="tracking-content" style="background-color: #e57373; color: #fff;gap:80px; display: flex; flex-direction: row;">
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
            @elseif($step['status'] == 'pending')
              <div class="tracking-item-pending waiting">
                <div class="tracking-date" style="display: flex; justify-content: center; align-items: center;">
                  <span style="color: #ffe066; font-size: 2.5rem;">
                    <i class="fas fa-hourglass-half"></i>
                  </span>                  
                </div>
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
                <div class="tracking-date">
                  <span>
                    {{ $step['date'] ? $step['date']->format('d M Y, H:i') : '' }}
                  </span>
                </div>
                <div class="tracking-icon status-intransit">
                  <svg class="svg-inline--fa fa-circle fa-w-16" aria-hidden="true" data-prefix="fas" data-icon="circle" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                </div>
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
            @endif
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Summary Section -->
<div class="container py-3">
  <div class="row">
    <div class="col-md-12 col-lg-12">
      <div class="summary-section">
        <h5><b>SUMMARY</b></h5>
        <ul class="summary-list">
          @foreach($summary as $item)
            <li class="summary-item">
              <strong>{{ $item['role'] }}:</strong> 
              @if($item['duration'])
                {{ $item['duration']->d }} hari {{ $item['duration']->h }} jam {{ $item['duration']->i }} menit
              @else
                -
              @endif
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
  <style>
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
    border: 1px solid #e5e5e5;
  }
  .tracking-item {
    border-left: 4px solid #00ba0d;
    position: relative;
    padding: 2rem 1.5rem 0.5rem 2.5rem;
    font-size: 0.9rem;
    margin-left: 3rem;
    min-height: 5rem;
    
  }
  .tracking-item:last-child {
    padding-bottom: 4rem;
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
    color: #767676;
    font-size: 13px;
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
    padding: 2rem 1.5rem 0.5rem 2.5rem;
    font-size: 0.9rem;
    margin-left: 3rem;
    min-height: 5rem;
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
    .tracking-item .tracking-date {
      position: absolute;
      left: -10rem;
      /* top: 3.7rem; */
      top: 2.5rem;
      width: 7.5rem;
      text-align: right;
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
    .tracking-item-pending .tracking-date {
      position: absolute;
      left: -10rem;
      width: 7.5rem;
      text-align: right;
      top: 2.5rem;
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
    background: #90ee90;
    border-radius: 12px;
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
              