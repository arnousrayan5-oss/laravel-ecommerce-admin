<!-- resources/views/components/admin-layout.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $title ?? 'Admin Dashboard' }}</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background-color: #f8f9fa; }
    /* Desktop sidebar */
    .sidebar-desktop {
      min-height: 100vh;
      background-color: #343a40;
      padding-top: 1rem;
    }
    .sidebar-desktop .nav-link {
      color: #adb5bd;
      padding: .6rem 1rem;
      border-radius: .375rem;
    }
    .sidebar-desktop .nav-link.active,
    .sidebar-desktop .nav-link:hover {
      background-color: #495057;
      color: #fff;
    }

    /* Ensure main content scrolls independently on small heights */
    main {
      min-height: 100vh;
    }

    /* Optional: slightly narrow container on large screens for better reading */
    @media (min-width: 1200px) {
      main.container-fluid > .container {
        max-width: 1100px;
      }
    }
  </style>
</head>
<body>
  <!-- Top navbar with sidebar toggle (visible on smaller screens) -->
  <nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
      <button class="btn btn-dark d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Toggle navigation">
        ☰
      </button>

      <a class="navbar-brand ms-2" href="#">Admin Panel</a>

      <div class="d-flex align-items-center">
        <!-- place for profile / logout / quick actions -->
        <div class="dropdown">
          <a class="text-white text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="me-2">Admin</span>
            <img src="https://via.placeholder.com/32" alt="avatar" class="rounded-circle" width="32" height="32">
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="dropdown-item" type="submit">Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row g-0">

      <!-- Offcanvas sidebar for small screens -->
      <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header bg-dark text-white">
          <h5 class="offcanvas-title" id="adminSidebarLabel">Admin Panel</h5>
          <button type="button" class="btn-close btn-close-white text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
          <nav class="nav flex-column">
            <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">👤 User Management</a>
            <a href="{{ route('admin.carousel') }}" class="nav-link {{ request()->routeIs('admin.carousel*') ? 'active' : '' }}">🖼️ Carousel</a>
            <a href="{{ route('admin.tags') }}" class="nav-link {{ request()->routeIs('admin.tags*') ? 'active' : '' }}">🏷️ Tags</a>
            <a href="{{ route('admin.products') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">📦 Products</a>
          </nav>
        </div>
      </div>

      <!-- Desktop sidebar (visible md and up) -->
      <aside class="col-md-3 col-lg-2 d-none d-md-block sidebar-desktop">
        <div class="px-3">
          <h5 class="text-light text-center mb-3">Admin Panel</h5>
          <nav class="nav flex-column">
            <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">👤 User Management</a>
            <a href="{{ route('admin.carousel') }}" class="nav-link {{ request()->routeIs('admin.carousel*') ? 'active' : '' }}">🖼️ Carousel</a>
            <a href="{{ route('admin.tags') }}" class="nav-link {{ request()->routeIs('admin.tags*') ? 'active' : '' }}">🏷️ Tags</a>
            <a href="{{ route('admin.products') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">📦 Products</a>
          </nav>
        </div>
      </aside>

      <!-- Main content -->
      <main class="col-12 col-md-9 ms-sm-auto col-lg-10 px-3">
        <div class="container py-4">
          {{ $slot }}
        </div>
      </main>
    </div>
  </div>

  <!-- Bootstrap bundle (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
