<nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
  <div class="container-fluid px-0">
    <div class="d-flex justify-content-between w-100" id="navbarSupportedContent">
      <div class="d-flex align-items-center">
      </div>
      <!-- Navbar links -->
      <ul class="navbar-nav align-items-center">
        <li class="nav-item dropdown ms-lg-3">
          <a class="nav-link dropdown-toggle pt-1 px-0" href="#" role="button"
          data-bs-toggle="dropdown" aria-expanded="false">
            <div class="media d-flex align-items-center">
              <div class="media-body ms-2 text-dark align-items-center d-none d-lg-block">
                <span class="mb-0 font-small fw-bold text-gray-900">
                  {{ $logedInUser->name }}
                  &nbsp;
                  <i class="bi bi-chevron-down"></i>
                </span>
              </div>
            </div>
          </a>
          <div class="dropdown-menu dashboard-dropdown dropdown-menu-end mt-2 py-1">
            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.change-password') }}">
              <i style="font-size: 20px;" class="bi bi-person-circle"></i>&nbsp;
              {{ trans ('dashboard.sidebar.change_password') }}
            </a>
            <div role="separator" class="dropdown-divider my-1"></div>
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0 p-0">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center">
                <i style="font-size: 20px; color: red;" class="bi bi-escape"></i>&nbsp;
                {{ trans ('dashboard.nav.sign_out') }}
              </button>
            </form>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>
