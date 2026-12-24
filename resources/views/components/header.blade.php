<header id="header">
    <div class="container-fluid">
        <div class="header-container">

            <!-- Left: CGC + NAAC logos -->
            <div class="header-left-section">
                <a href="{{ url('/') }}" class="header-logo-primary primary-logo" aria-label="Chandigarh Group of Colleges">
                    <img src="{{ asset('images/full-logo.gif') }}" alt="Chandigarh Group of Colleges" class="website-header-logo logo-dark">
                    <img src="{{ asset('images/full-logo-white.webp') }}" alt="Chandigarh Group of Colleges" class="website-header-logo logo-light">
                </a>
                <div class="header-logo-secondary sec-logo">
                    <img src="{{ asset('images/naac_black.png') }}" alt="NAAC Grade A+" class="website-header-logo logo-dark">
                    <img src="{{ asset('images/naac-white.webp') }}" alt="NAAC Grade A+" class="website-header-logo logo-light">
                </div>
            </div>

            <!-- Middle: ek line ka text -->
            <p class="header-center-text">Now Known as</p>

            <!-- Right: logo + button -->
            <div class="header-right-section">
                <div class="header-event-logo">
                    <img src="{{ asset('images/cgcu-logo-color.webp') }}" alt="CGC University, Mohali" class="website-header-logo logo-dark">
                    <img src="{{ asset('images/cgcu-logo-white.webp') }}" alt="CGC University, Mohali" class="website-header-logo logo-light">
                </div>
                <div class="login-btn">
                    <a href="{{ route('student.login') }}" class="nav-button login-button text-decoration-none">
                        <span class="btn-text-full">Join Convocation 2026</span>
                        <span class="btn-text-short">Join Now</span>
                        <img src="{{ asset('images/Arrow-13.png') }}" alt="" class="nav-arrow">
                    </a>
                </div>
            </div>

        </div>
    </div>
</header>