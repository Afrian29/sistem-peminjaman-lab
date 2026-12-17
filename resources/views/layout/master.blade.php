<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css" />

  @stack('styles')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <!-- style custom -->
    <style>
      :root, [data-bs-theme=light]{
        --bs-body-font-family: "Lato", sans-serif;
        --bs-font-sans-serif: "Lato", sans-serif;
      }
        body, html{
            font-family: "Lato", sans-serif;
            font-weight: 400;
            font-style: normal;
            height: 100%;
            margin: 0;
            overflow-x: hidden;
        }
        .app-sidebar {
          --lte-sidebar-bg: #FFFFFF;
          --lte-sidebar-color: #475569;
          --lte-sidebar-menu-active-bg: #D31F28;
          --lte-sidebar-menu-active-color: #FFFFFF;
        }
        .heading-table-red{
          --bs-table-bg: black;
          --bs-table-color: white;
          background-color: black !important;
          color: white;
        }
        .red-bg{
          background-color: #D31F28 !important;
          color: white !important;
        }
        .red-tx{
          color: #D31F28 !important;
        }
        .red-outline {
        outline: 1px solid #D31F28 !important;
        outline-offset: -2px; 
        }
        .sidebar-menu .nav-link:not(.active):hover {
          background-color: #FEF2F2 !important;
          color: #D31F28 !important;
        }
        .nav-link.active{
            font-weight:bold !important;
        }

        .dropdown-item.active,
        .dropdown-item:active{
          background-color: #D31F28  !important;
        }

        .dropdown-item:not(.active):hover{
          background-color: #FEF2F2 !important;
        }
        .sidebar-brand {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 12px 16px;
        }

        .sidebar-logo {
            display: block;
            width: 100%;
            max-width: 220px;
            height: auto;
            object-fit: contain;
        }
        .brand-text{
          color: #D31F28 !important;
          font-weight: bolder !important;
        }
        .avatar { 
            width: 35px; 
            height: 35px; 
            border-radius: 50%; 
            background: maroon; 
            color: #fff; display: 
            grid; place-items: center; 
            font-weight: bold; }
    </style>
  <title>Laboratiorium</title>

</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">

    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                @yield('header')
            </a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
              <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
              <div style="min-width: 80px;">
                <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                <small class="text-secondary">{{ session('active_role') }}</small>
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              @foreach (auth()->user()->roles as $r)
                  <li>
                      <form action="{{ route('role.switch') }}" method="POST">
                          @csrf
                          <input type="hidden" name="role" value="{{ $r->nama_role }}">
                          <button class="dropdown-item {{ session('active_role') === $r->nama_role ? 'active' : '' }}">
                              {{ $r->nama_role }}
                          </button>
                      </form>
                  </li>
              @endforeach
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button class="dropdown-item text-danger">Keluar</button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Sidebar -->
    @include('layout.sidebar')


    <!-- Main content -->
    @hasSection('custom-content')
      @yield('custom-content')
    @else
      @include('layout.content')
    @endif

  </div>

  @stack('scripts')

    <!-- <script src="https://jsdelivr.net"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/js/adminlte.min.js"></script>
    
</body>
</html>