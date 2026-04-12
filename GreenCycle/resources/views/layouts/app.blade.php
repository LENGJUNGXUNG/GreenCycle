<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'GreenCycle' }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #198754;
            --primary-hover: #146c43;
            --sidebar-bg: #ffffff;
            --sidebar-text: #495057;
            --sidebar-active-bg: #e8f5e9;
            --sidebar-active-text: #198754;
        }
        body { font-family: 'Nunito', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar-link {
            border-radius: 12px;
            padding: 12px 18px;
            color: var(--sidebar-text);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        .sidebar-link:hover {
            background-color: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
            transform: translateX(5px);
        }
        .sidebar-link.active {
            background-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.25);
        }
        .sidebar-link i { margin-right: 12px; font-size: 1.1rem; }

        /* Card & UI Elements */
        .stat-card { 
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
        }
        .stat-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 0.5rem 1.5rem rgba(25, 135, 84, 0.2) !important;
        }
        
        /* Page Transition */
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        
        /* Form Inputs */
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
            border-color: #198754;
        }

        /* Shared table and section visual rhythm */
        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.04) !important;
        }
        .table thead th {
            font-size: 0.82rem;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 700;
            background: #f8f9fa;
        }
        .table td {
            vertical-align: middle;
        }

        .mobile-topbar-title {
            font-size: 1rem;
            line-height: 1.2;
        }

        @media (max-width: 767.98px) {
            .stat-card:hover {
                transform: none;
            }

            .table {
                font-size: 0.92rem;
            }

            .dropdown-menu {
                max-width: calc(100vw - 1rem);
            }
        }
    </style>
</head>
<body>
@php
    $role = auth()->user()->role;
@endphp
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-12 col-md-3 col-lg-2 bg-white border-end shadow-sm p-0 d-none d-md-flex flex-column sidebar">
            <div class="p-4 border-bottom">
                <a href="{{ route('dashboard') }}" class="text-decoration-none px-2 d-block">
                    <h4 class="fw-bold text-success mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-recycle fs-3"></i> GreenCycle
                    </h4>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill mt-2">
                        {{ ucfirst(auth()->user()->role) }} Portal
                    </span>
                </a>
            </div>
            <div class="nav flex-column gap-2 p-3 flex-grow-1">
                @if(auth()->user()->role === 'resident')
                    <a class="sidebar-link {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}" href="{{ route('resident.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                    <a class="sidebar-link {{ request()->routeIs('resident.submit') ? 'active' : '' }}" href="{{ route('resident.submit') }}"><i class="bi bi-truck"></i> Schedule Pickup</a>
                    <a class="sidebar-link {{ request()->routeIs('resident.history') ? 'active' : '' }}" href="{{ route('resident.history') }}"><i class="bi bi-clock-history"></i> My History</a>
                    <a class="sidebar-link {{ request()->routeIs('resident.points') ? 'active' : '' }}" href="{{ route('resident.points') }}"><i class="bi bi-gift"></i> Rewards</a>
                @elseif(auth()->user()->role === 'staff')
                    <a class="sidebar-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                    <a class="sidebar-link {{ request()->routeIs('staff.pickups') ? 'active' : '' }}" href="{{ route('staff.pickups') }}"><i class="bi bi-truck"></i> Assigned Pickups</a>
                @elseif(auth()->user()->role === 'admin')
                    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                    <a class="sidebar-link {{ request()->routeIs('admin.pickups') ? 'active' : '' }}" href="{{ route('admin.pickups') }}"><i class="bi bi-list-task"></i> Manage Pickups</a>
                    <a class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
                    <a class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="bi bi-bar-chart"></i> Reports</a>
                    <a class="sidebar-link {{ request()->routeIs('admin.zones') ? 'active' : '' }}" href="{{ route('admin.zones') }}"><i class="bi bi-geo-alt"></i> Zones</a>
                @endif
            </div>
            <div class="p-3 border-top mt-auto">
                <div class="d-flex align-items-center gap-3 px-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=198754&color=fff" class="rounded-circle" width="40" height="40" alt="Profile">
                    <div class="small">
                        <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.8rem;">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile Navigation -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold text-success mb-0" id="mobileSidebarLabel">
                    <i class="bi bi-recycle me-1"></i> GreenCycle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="mb-3 px-2">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">
                        {{ ucfirst($role) }} Portal
                    </span>
                </div>

                <div class="nav flex-column gap-2 flex-grow-1">
                    @if($role === 'resident')
                        <a class="sidebar-link {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}" href="{{ route('resident.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                        <a class="sidebar-link {{ request()->routeIs('resident.submit') ? 'active' : '' }}" href="{{ route('resident.submit') }}"><i class="bi bi-truck"></i> Schedule Pickup</a>
                        <a class="sidebar-link {{ request()->routeIs('resident.history') ? 'active' : '' }}" href="{{ route('resident.history') }}"><i class="bi bi-clock-history"></i> My History</a>
                        <a class="sidebar-link {{ request()->routeIs('resident.points') ? 'active' : '' }}" href="{{ route('resident.points') }}"><i class="bi bi-gift"></i> Rewards</a>
                    @elseif($role === 'staff')
                        <a class="sidebar-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                        <a class="sidebar-link {{ request()->routeIs('staff.pickups') ? 'active' : '' }}" href="{{ route('staff.pickups') }}"><i class="bi bi-truck"></i> Assigned Pickups</a>
                    @elseif($role === 'admin')
                        <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.pickups') ? 'active' : '' }}" href="{{ route('admin.pickups') }}"><i class="bi bi-list-task"></i> Manage Pickups</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="bi bi-bar-chart"></i> Reports</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.zones') ? 'active' : '' }}" href="{{ route('admin.zones') }}"><i class="bi bi-geo-alt"></i> Zones</a>
                    @endif
                </div>

                <div class="border-top pt-3 mt-3">
                    <div class="d-flex align-items-center gap-2 px-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=198754&color=fff" class="rounded-circle" width="36" height="36" alt="Profile">
                        <div class="small">
                            <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button class="btn btn-outline-danger w-100 fw-bold" type="submit">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-12 col-md-9 col-lg-10 p-0 bg-light">
            <nav class="navbar navbar-expand-lg bg-white shadow-sm px-3 px-md-4 py-2 border-bottom sticky-top">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <button class="btn btn-light d-md-none border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open navigation menu">
                        <i class="bi bi-list fs-4 text-success"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark d-md-none mobile-topbar-title">{{ $title ?? 'Dashboard' }}</h5>
                    <div class="d-none d-md-block">
                        <h5 class="mb-0 fw-bold text-dark">{{ $title ?? 'Dashboard' }}</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                    <div class="d-none d-sm-block dropdown">
                        <button class="btn btn-light position-relative rounded-circle p-2 shadow-sm border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5 text-secondary"></i>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                <span class="visually-hidden">New alerts</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-0 rounded-4 overflow-hidden" style="width: 320px;">
                            <li class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold text-dark">Notifications</h6>
                                <span class="badge bg-success rounded-pill">2 New</span>
                            </li>
                            @if(auth()->user()->role === 'resident')
                            <li><a class="dropdown-item p-3 border-bottom d-flex align-items-start gap-3" href="#">
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle flex-shrink-0">
                                    <i class="bi bi-truck fs-5"></i>
                                </div>
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-dark small">Pickup Confirmed</span>
                                        <small class="text-muted" style="font-size: 0.7rem">2h ago</small>
                                    </div>
                                    <p class="text-muted small mb-0 text-wrap line-clamp-2">Your request #1024 has been scheduled for tomorrow morning.</p>
                                </div>
                            </a></li>
                            <li><a class="dropdown-item p-3 border-bottom d-flex align-items-start gap-3" href="#">
                                <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle flex-shrink-0">
                                    <i class="bi bi-star-fill fs-5"></i>
                                </div>
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-dark small">New Milestone!</span>
                                        <small class="text-muted" style="font-size: 0.7rem">1d ago</small>
                                    </div>
                                    <p class="text-muted small mb-0 text-wrap line-clamp-2">You've reached 'Eco Warrior' status! Check your rewards.</p>
                                </div>
                            </a></li>
                            @else
                                <li><div class="p-4 text-center text-muted small">No new notifications</div></li>
                            @endif
                            <li><a class="dropdown-item p-2 text-center small fw-bold text-primary bg-light" href="#">View All Activity</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-white dropdown-toggle border-0 fw-bold d-flex align-items-center gap-2" data-bs-toggle="dropdown" type="button">
                            <span class="d-none d-sm-inline">My Account</span>
                            <i class="bi bi-person-circle d-sm-none"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger fw-bold" type="submit"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <section class="p-3 p-md-5 fade-in">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm border-0">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </section>
            
            <footer class="p-4 text-center text-muted small mt-auto">
                <div>&copy; {{ date('Y') }} GreenCycle. Making the world cleaner.</div>
                <div class="mt-2 text-muted fst-italic" style="font-size: 0.75rem;">
                    This application was developed with the assistance of Artificial Intelligence tools (GitHub Copilot) for educational purposes.
                </div>
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
