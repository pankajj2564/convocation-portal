<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Convocation Portal</title>
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/convocation-login.css') }}">
</head>
<body class="cv-login-page">

    <main class="cv-login">
        <section class="cv-login__card">

            <!-- Left: brand panel -->
            <div class="cv-login__brand">
                <div class="cv-login__logo-wrap">
                    <img src="{{ asset('admin/images/cgcj-logo.webp') }}" alt="CGC Mohali, Jhanjeri" class="cv-login__logo">
                </div>
                <h1 class="cv-login__title"><strong>Seventh</strong> Convocation <span>Ceremony 2026</span></h1>
                <div class="cv-login__line" aria-hidden="true"></div>
                <p class="cv-login__tag">A Journey Concluded. A New One Now Awaits.</p>
            </div>

            <!-- Right: login form -->
            <div class="cv-login__form">
                <div class="cv-login__head">
                    <span class="cv-login__icon" aria-hidden="true"><i class="fas fa-user-graduate"></i></span>
                    <h2>Student Convocation Login</h2>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="loginForm" action="{{ route('student.send.otp') }}" method="POST">
                    @csrf
                    <label for="identifier" class="cv-label">Enter Roll No, Phone Number, or Email</label>
                    <div class="cv-input {{ $errors->has('identifier') ? 'is-invalid' : '' }}">
                        <span class="cv-input__icon" aria-hidden="true"><i class="fas fa-id-card"></i></span>
                        <input type="text" id="identifier" name="identifier" class="cv-input__field"
                               value="{{ old('identifier') }}" placeholder="e.g. ROLL101 or 9876543210"
                               autocomplete="username" autofocus required>
                    </div>

                    <button type="submit" class="cv-btn-main">
                        <i class="fas fa-paper-plane"></i> Send OTP
                    </button>
                </form>
                @php $helpdeskPhone = '7341103762'; @endphp
                <div class="cv-help">
                    <span class="cv-help__icon" aria-hidden="true"><i class="fas fa-headset"></i></span>
                    <div class="cv-help__text">
                        <p class="cv-help__title">Facing any problem while logging in?</p>
                        <a href="tel:+91{{ $helpdeskPhone }}" class="cv-help__link">
                            Call Help Desk: <strong>{{ $helpdeskPhone }}</strong>
                        </a>
                    </div>
                </div>
            </div>   {{-- yahan cv-login__form band hota hai --}}
            </div>

        </section>
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Double click se OTP do baar na jaye
        (function () {
            var form = document.getElementById('loginForm');
            var btn  = form.querySelector('button[type="submit"]');
            var original = btn.innerHTML;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending OTP...';
            });
            // browser ke back button se wapas aane par button phir se chalu
            window.addEventListener('pageshow', function () {
                btn.disabled = false;
                btn.innerHTML = original;
            });
        })();
    </script>
</body>
</html>