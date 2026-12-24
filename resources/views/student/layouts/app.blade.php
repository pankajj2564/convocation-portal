<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow" />
    <title>@yield('title', 'Student Portal - Convocation Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
</head>
<body class="bg-light">

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('admin/images/cgcj-logo.webp') }}" alt="CGC Mohali, Jhanjeri" width="200" height="auto">
            <small class="text-muted d-block mt-2">Role: Student</small>
        </div>
        <ul class="list-unstyled components">
            <li class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <a href="{{ route('student.dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
            </li>
            <!-- Agar student ke liye aur bhi pages hon (jaise Profile/History), toh unko yahan add kar sakte hain -->
        </ul>        
        <div class="p-3">
            <form action="{{ route('student.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 btn-sm"><i class="fas fa-sign-out-alt me-1"></i> Logout</button>
            </form>
        </div>
        <div class="px-3 mt-4 mb-2">
            <div class="p-3 rounded bg-secondary bg-opacity-10 border border-secondary text-white">
                <!-- Support Header / Headset Icon -->
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-headset text-info fs-4 me-2"></i>
                    <div>
                        <div class="fw-bold" style="font-size: 14px; line-height: 1.2;">Sunny Kandal</div>
                        <div class="text-light opacity-75" style="font-size: 11px;">(Deputy Registrar)</div>
                    </div>
                </div>
                
                <!-- Phone Number with Clickable Link -->
                <div class="small mt-2 pt-2 border-top border-secondary">
                    <a href="tel:9875931772" class="text-white text-decoration-none d-flex align-items-center">
                        <i class="fas fa-phone me-2 text-success" style="font-size: 12px;"></i> 
                        <span class="fw-bold">9875931772</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 p-3 rounded">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h5">Welcome, {{ auth()->guard('student')->user()->name ?? 'Student' }}</span>
            </div>
        </nav>

        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>