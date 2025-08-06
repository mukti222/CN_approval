                              
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="screensizenav">
  <div class="">
    <ul class="navbar-nav">
      <li>
        <a href="/">Home</a>
      </li>
      <li>
        <a href="{{ route('writer.dashboard') }}">Writer Dashboard</a>
      </li>
      <li>
        <a href="{{ route('publisher.dashboard') }}">Admin Dashboard</a>
      </li>
      @auth
    <li>
        <form method="POST" action="{{ route('writer.logout') }}">
            @csrf
            <button type="submit">
                Logout
            </button>
        </form>
    </li>
    @endauth
    </ul>
  </div>
  </div>
</nav>

<style>
.screensizenav{
    width: 1260px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

.navbar {
  display: flex;
  justify-content: center;
  align-items: center;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100px;
  background-color: rgba(98, 151, 222, 0.5); /* Transparan dari #6297de */
  backdrop-filter: blur(10px); /* Efek kaca */
  -webkit-backdrop-filter: blur(10px); /* Safari */
  z-index: 999; /* Di atas konten lain */
  border-bottom: 1px solid rgba(255, 255, 255, 0.2); /* Optional: garis bawah transparan */
}  

.left-navbar{
    width: 40%;
}

.navbar-nav{
    gap: 10%;
}

</style>
                        

