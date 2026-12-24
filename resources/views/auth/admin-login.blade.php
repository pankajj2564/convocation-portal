<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow" />
    <title>Admin & Staff Login - Convocation Portal</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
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
                    <span class="cv-login__icon" aria-hidden="true"><i class="fas fa-user-shield"></i></span>
                    <h2>Admin &amp; Staff Portal Login</h2>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <label for="email" class="cv-label">Email Address</label>
                    <div class="cv-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                        <span class="cv-input__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="cv-input__field"
                               value="{{ old('email') }}" placeholder="admin@example.com"
                               autocomplete="email" required autofocus>
                    </div>

                    <label for="password" class="cv-label">Password</label>
                    <div class="cv-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <span class="cv-input__icon" aria-hidden="true"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="cv-input__field"
                               placeholder="********" autocomplete="current-password" required>
                        <button type="button" class="cv-input__toggle" id="togglePassword"
                                aria-label="Show password" aria-pressed="false">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>

                    <button type="submit" class="cv-btn-main">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
            </div>

        </section>
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            // Password show / hide
            var pwd = document.getElementById('password');
            var toggle = document.getElementById('togglePassword');
            toggle.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                toggle.firstElementChild.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            });

            // Double click se form do baar submit na ho
            var form = document.getElementById('loginForm');
            var btn  = form.querySelector('button[type="submit"]');
            var original = btn.innerHTML;
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing in...';
            });
            // back button se wapas aane par button phir chalu
            window.addEventListener('pageshow', function () {
                btn.disabled = false;
                btn.innerHTML = original;
            });
        })();
    </script>
</body>
</html>