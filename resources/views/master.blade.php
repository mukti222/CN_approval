{{-- 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MyApp')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @stack('styles')
</head>

<body style="height:2000px">
  @include('layouts.navbar')
  <div style="height: 100px;"></div>
  <div class="container mt-4">
  @yield('content')         
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html> --}}


{{-- scroll to top --}}



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kaiadmin - Bootstrap 5 Admin Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="{{ asset('assets/img/kaiadmin/favicon.ico') }}"
      type="image/x-icon"
    />

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    @stack('styles')

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>
  </head>

  <body>
    <div class="wrapper sidebar_minimize">
      @include('layouts.sidebar')

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <div class="logo-header" data-background-color="dark">
              {{-- <a href="{{ url('/cn/dashboard') }}" class="logo">
                <img 
                  src="{{ asset('assets/img/logo.png') }}"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                  style="margin-right: 10px;"
                />
                
              </a> --}}
              {{-- jika klik tombol ini maka, toggle sidebar expand dan minimize--}}
              <div class="buttonsidebar">
                <i class="fa-solid fa-bars" style="color: #ffffff;"></i>
              </div>
              {{-- end ofjika klik tombol ini maka, toggle sidebar expand dan minimize--}}

              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
          </div>

          @include('layouts.navbar-new')
        </div>

        {{-- <div class="container" style="background: linear-gradient(35deg, #c5e5ff 0%, #f7fcff 100%);"> --}}
        <div class="container" 
        style="background: linear-gradient(35deg, #c9e7ff 0%, #f7fcff 100%); height: auto;">
           @yield('content')
        </div>


        <button
        type="button"
        class="btn btn-primary btn-floating btn-lg"
        id="btn-back-to-top"
        style="border-radius: 20px;"
        >
  <i class="fas fa-arrow-up"></i>
  <label style="color: #fff!important;"> Back to Top</label>
</button>
<style>
#btn-back-to-top {
    color: #fff;
  position: fixed;
  bottom: 20px;
  padding: 10px !important;
  right: 20px;
  display: none;
  z-index: 1000;
}</style>

         @include('layouts.footer')
      </div>
    </div>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    
    <!-- Datatables -->
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    @stack('scripts')

    <script>
      let mybutton = document.getElementById("btn-back-to-top");
      
      if (mybutton) {
        window.onscroll = function () {
          scrollFunction();
        };
        
        function scrollFunction() {
          if (
            document.body.scrollTop > 20 ||
            document.documentElement.scrollTop > 20
          ) {
            mybutton.style.display = "block";
          } else {
            mybutton.style.display = "none";
          }
        }
        
        mybutton.addEventListener("click", backToTop);
        
        function backToTop() {
          document.body.scrollTop = 0;
          document.documentElement.scrollTop = 0;
        }
      }
    </script>
    @include('layouts.right-sidebar')
  </body>
</html>

<style>
.page-animate-in {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s cubic-bezier(.4,0,.2,1), transform 0.6s cubic-bezier(.4,0,.2,1);
}
.page-animate-in.visible {
  opacity: 1;
  transform: translateY(0);
}
</style>

