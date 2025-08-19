<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  .right-sidebar {
    transition: width 0.4s cubic-bezier(.4,2,.6,1);
  }
  .right-sidebar:hover {
    width: 320px;
  }
  .right-sidebar .nav-link {
    display: flex;
    align-items: center;
    font-size: 1.2rem;
    padding: 10px 8px 10px 18px;
    border-radius: 8px;
    transition: background 0.2s, color 0.2s;
    white-space: nowrap;
    justify-content: flex-start;
    min-height: 44px;
  }
  .right-sidebar .sidebar-label {
    opacity: 0;
    margin-left: 0;
    max-width: 0;
    /* overflow: hidden; */
    white-space: nowrap;
    transition:
      opacity 0.3s 0.1s,
      margin-left 0.3s 0.1s,
      max-width 0.4s cubic-bezier(.4,2,.6,1);
    display: inline-block;
    vertical-align: middle;
  }
  .right-sidebar:hover .sidebar-label,
  .right-sidebar.sidebar-open .sidebar-label {
    opacity: 1;
    margin-left: 10px;
    max-width: 180px;
    transition:
      opacity 0.3s 0.15s,
      margin-left 0.3s 0.15s,
      max-width 0.4s cubic-bezier(.4,2,.6,1);
  }
  .right-sidebar .nav-link:hover {
    background: #282a3c;
  }
  .right-sidebar .nav-item.actived .nav-link {
    background: linear-gradient(90deg, #4e54c8 0%, #8f94fb 100%);
    color: #fff !important;
    font-weight: bold;
    box-shadow: 0 2px 8px rgba(78,84,200,0.15);
    transition: background 0.3s, box-shadow 0.3s;
  }
  .right-sidebar .nav-item.actived .nav-link i {
    color: #fff !important;
    text-shadow: 0 2px 8px rgba(78,84,200,0.25);
  }
  .right-sidebar .nav-item.actived .sidebar-label {
    color: #fff !important;
    letter-spacing: 1px;
    text-shadow: 0 2px 8px rgba(78,84,200,0.15);
  }
  .sidebar-section-title {
    color: #8f94fb;
    font-size: 0.95rem;
    font-weight: bold;
    letter-spacing: 1px;
    margin: 18px 0 8px 8px;
    padding-left: 2px;
    text-transform: uppercase;
    opacity: 0;
    max-height: 0;
    transition: opacity 0.3s 0.1s, max-height 0.3s;
    pointer-events: none;
    display: block;
  }

  .right-sidebar:hover .sidebar-section-title,
  .right-sidebar.sidebar-open .sidebar-section-title {
    opacity: 0.7;
    max-height: 40px;
    transition: opacity 0.3s 0.2s, max-height 0.3s;
  }

  #sidebar-blocker {
  }

  /* Mobile Navbar */
  .custom-navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 56px;
    background: #1a2035;
    color: #fff;
    padding: 0 16px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1100;
  }
  .navbar-btn {
    background: none;
    border: none;
    color: #fff;
    font-size: 1.6rem;
    cursor: pointer;
    padding: 8px;
  }
  .navbar-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.1rem;
    font-weight: bold;
  }
  .navbar-logo {
    height: 32px;
    width: 32px;
    object-fit: contain;
  }
  @media (min-width: 800px) {
    .custom-navbar {
      display: none;
    }
  }
  @media (max-width: 950px) {
    .right-sidebar {
      top: 56px !important;
      height: calc(100vh - 56px) !important;
      width: 0px !important;
    }
  }
  .right-sidebar.sidebar-open {
    width: 320px !important;
    min-width: 320px !important;
    max-width: 320px !important;
    transition: width 0.4s cubic-bezier(.4,2,.6,1);
    overflow-x: visible !important;
  }

</style>


@php
    $currentUser = Auth::user();
    $hasUCNApproverRole = false;
    if ($currentUser) {
        $hasUCNApproverRole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->whereIn('upcn_roles.role', ['AE','AS', 'RAM', 'PE', 'SM', 'CGM'])
            ->exists();
    }
@endphp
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

<nav class="custom-navbar" style="padding-top: 15px;">
  <button id="hamburger-btn" class="navbar-btn">
    <i class="fas fa-bars"></i>
  </button>
  <div class="navbar-title">
    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="navbar-logo">
    <span>Agroveta Credit Note</span>
  </div>
  <button class="navbar-btn">
    <i class="fas fa-ellipsis-v"></i>
  </button>
</nav>

<div id="sidebar-blocker" style="width: 5px; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1050; transition: width 0.3s; overflow-x: hidden; background: #1a2035 !important; z-index: 99999; opacity : 0.1; "></div>
<div class="right-sidebar" id="rightSidebar" data-background-color="dark" style="width: 75px; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1050; transition: width 0.3s; overflow-x: hidden; background: #1a2035!important;">
  <div class="right-sidebar-content" style="padding: 20px 10px;">
    <ul class="nav flex-column">
      <!-- Section: Main -->
      <li class="sidebar-section-title">CN Approval</li>
      <li class="nav-item mb-3 {{ request()->is('cn/dashboard') ? 'actived' : '' }}">
        <a href="/cn/dashboard" class="nav-link text-white" title="Home">
          <i class="fas fa-home"></i>
          <span class="sidebar-label">Home</span>
        </a>
      </li>
      @if($hasUCNApproverRole)
      @if($hasAERole)
      <li class="nav-item mb-3 {{ request()->is('cn/form-usulan-cn') ? 'actived' : '' }}">
        <a href="/cn/form-usulan-cn" class="nav-link text-white" title="Buat Form UCN">
          <i class="fa-solid fa-file-circle-plus"></i>
          <span class="sidebar-label">Buat Form UCN</span>
        </a>
      </li>
      @endif
      @endif
      {{-- <li class="nav-item mb-3 {{ (request()->is('cn/monitor-ucn') || Str::contains(request()->path(), 'revise-ucn')) ? 'actived' : '' }}">
        <a href="/cn/monitor-ucn" class="nav-link text-white" title="Monitor UCN">
          <i class="fas fa-list"></i>
          <span class="sidebar-label">Monitor Daftar UCN</span>
        </a>
      </li>/cn/detail-ucn --}}
      @if($hasUCNApproverRole)
      <li class="nav-item mb-3 {{ 
        (request()->is('cn/monitor-ucn') || 
         Str::contains(request()->path(), 'revise-ucn') || 
         Str::contains(request()->path(), 'detail-ucn')) 
         ? 'actived' : '' }}">
        <a href="/cn/monitor-ucn" class="nav-link text-white" title="Monitor UCN">
          <i class="fas fa-list"></i>
          <span class="sidebar-label">Monitor Daftar UCN</span>
        </a>
      </li>    
      @endif   

      @if($hasAERole)
      <li class="nav-item mb-3 {{ request()->is('cn/form-pencairan-cn') ? 'actived' : '' }}">
        <a href="/cn/form-pencairan-cn" class="nav-link text-white" title="Buat Form UPCN">
          <i class="fa-solid fa-file-circle-plus"></i>
          <span class="sidebar-label">Buat Form UPCN</span>
        </a>
      </li>
      @endif
      <li class="nav-item mb-3 {{ 
        (request()->is('cn/monitor-upcn') || 
         Str::contains(request()->path(), 'revise-upcn') || 
         Str::contains(request()->path(), 'detail-upcn')) 
         ? 'actived' : '' }}">
        <a href="/cn/monitor-upcn" class="nav-link text-white" title="Monitor UPCN">
          <i class="fas fa-list"></i>
          <span class="sidebar-label">Monitor Daftar UPCN</span>
        </a>
      </li>
      
    </ul>
</div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
  var sidebar = document.getElementById('rightSidebar');
  sidebar.addEventListener('mouseenter', function() {
    sidebar.style.width = '320px';
    // Tidak perlu atur display/maxWidth/opacity via JS, cukup CSS
  });
  sidebar.addEventListener('mouseleave', function() {
    sidebar.style.width = '75px';
    // Tidak perlu atur display/maxWidth/opacity via JS, cukup CSS
  });

  // Blokir interaksi sidebar selama 2 detik saat halaman dibuka
  var blocker = document.getElementById('sidebar-blocker');
  if (blocker) {
    setTimeout(function() {
      blocker.style.opacity = '0';
      blocker.style.pointerEvents = 'none';
      setTimeout(function() {
        if (blocker.parentNode) blocker.parentNode.removeChild(blocker);
      }, 400); // tunggu transisi opacity selesai
    }, 500);
  }

  var mobileToggle = document.getElementById('hamburger-btn');
  if (mobileToggle && sidebar) {
    mobileToggle.addEventListener('click', function() {
      sidebar.classList.toggle('sidebar-open');
    });
  }

  // Optional: klik di luar sidebar untuk close di mobile
  document.addEventListener('click', function(e) {
    if (
      window.innerWidth < 800 &&
      sidebar.classList.contains('sidebar-open') &&
      !sidebar.contains(e.target) &&
      !mobileToggle.contains(e.target)
    ) {
      sidebar.classList.remove('sidebar-open');
    }
  });
});
</script>
