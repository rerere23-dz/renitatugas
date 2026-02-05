<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>{{ config('app.name') }}</title>

<link rel="icon" href="{{ asset('images/ico1.png') }}">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 56px;
    left: 0;
    height: 100%;
    width: 250px;
    background: #1f2937;
    color: white;
    padding-top: 15px;
    overflow-y: auto;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #d1d5db;
    text-decoration: none;
    transition: 0.2s;
}

.sidebar a:hover {
    background: #374151;
    color: white;
}

.sidebar a.active {
    background: #2563eb;
    color: white;
}

/* CONTENT */
.main-content {
    margin-left: 250px;
    margin-top: 70px;
    padding: 20px;
}

/* BREADCRUMB */
.page-title {
    font-size: 20px;
    font-weight: 600;
}
</style>

</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">

        <span class="navbar-brand fw-semibold">
            <i class="bi bi-box-seam"></i> Data Barang
        </span>

        <div class="dropdown">
            <a class="text-white dropdown-toggle text-decoration-none"
               href="#" role="button" data-bs-toggle="dropdown">

               <i class="bi bi-person-circle"></i>
               {{ auth()->user()->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>

{{-- SIDEBAR --}}
<div class="sidebar">

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>
<a href="{{ route('users.index') }}"
       class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-person"></i>
        Pengguna
    </a>
    <a href="{{ route('divisions.index') }}"
       class="{{ request()->routeIs('divisions.*') ? 'active' : '' }}">
        <i class="bi bi-diagram-3"></i>
        Divisions
    </a>

    <a href="{{ route('inventories.index') }}"
       class="{{ request()->routeIs('inventories.*') ? 'active' : '' }}">
        <i class="bi bi-box"></i>
        Data Barang
    </a>

    <a href="{{ route('borrowings.index') }}"
       class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i>
        Peminjaman
    </a>

</div>

{{-- CONTENT --}}
<div class="main-content">

    {{-- PAGE TITLE --}}
    <div class="mb-3 page-title">
        {{ $title ?? 'Dashboard' }}
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{ $slot }}

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
