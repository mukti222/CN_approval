<nav
    class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
>
    <div class="container-fluid">
        <nav
            class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
        >
            <!--  -->
            <div class="logo-container" style="width:50px; height: 50px; display: flex; justify-content: center; align-items: center;  overflow: hidden;">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="logo" style="border-radius: 20%; max-width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div
                style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    width: 100%;
                "
            >
                <h1>Agroveta Credit Note</h1>
            </div>
        </nav>

        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            <li
                class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
            >
                <a
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    <i class="fa fa-search"></i>
                </a>
                <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                        <div class="input-group">
                            <input
                                type="text"
                                placeholder="Search ..."
                                class="form-control"
                            />
                        </div>
                    </form>
                </ul>
            </li>


            @auth
            <li class="nav-item topbar-user dropdown hidden-caret">
              <a
                class="dropdown-toggle profile-pic"
                {{-- data-bs-toggle="dropdown" --}}
                href="#"
                aria-expanded="false"
              >
                {{-- <div class="avatar-sm"
                style="
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            color: #666;
                        "
                        >
                    <i
                        class="fas fa-user fa-2x"
                        style="
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            color: #666;
                        "
                        ></i>
                </div> --}}
                <span class="" style="margin-left: 8px;">
                    <span class="op-7">Hi,</span>
                    @php
                        $user = Auth::user();
                        $role = $user->upcnRoles->first()?->role; // ambil role pertama (jika ada)
                    @endphp
                                    
                    <span class="fw-bold">
                        You are logged in as {{ $role ?? 'No Role' }}
                    </span>
                </span>
              </a>
            </li>
            @endauth

            <div class="ms-md-auto py-2 py-md-0">
                @auth
                    <!-- untuk logout -->
                    <form
                        action="{{ route("logout") }}"
                        method="POST"
                        class="d-inline"
                    >
                        @csrf
                        <button type="submit" class="btn btn-primary btn-round">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- untuk login -->
                    <a
                        href="{{ route("login") }}"
                        class="btn btn-primary btn-round"
                    >
                        Login
                    </a>
                @endauth
            </div>
        </ul>
    </div>
</nav>

