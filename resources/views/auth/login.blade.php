<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign In - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg,#f4f7fb 0%,#ffffff 100%); min-height:100vh; display:flex; align-items:center; }
        .card { box-shadow: 0 8px 30px rgba(18, 38, 63, .08); border:0; border-radius:12px; }
        .brand { width:56px; height:56px; display:inline-flex; align-items:center; justify-content:center; border-radius:10px; background:#0d6efd; color:#fff; font-weight:700; font-size:20px; }
        .form-note { font-size:.9rem; color:#6c757d; }
        .social-btn { border:1px solid #e9ecef; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="text-center mb-4">
                <img src="{{ asset('storage/images/user.png') }}" alt="" style="width: auto; height: 56px;" class="mb-3">
                <h4 class="mb-0">Welcome back</h4>
                <p class="form-note">Sign in to continue to {{ config('app.name', 'Laravel') }}.</p>
            </div>

            <div class="card p-4">
                @if(session('status'))
                    <div class="alert alert-success mb-3" role="alert">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('web.login.process') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small">Email address</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                               placeholder="you@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="password" class="form-label small">Password</label>
                        <div class="input-group">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="current-password" placeholder="Enter your password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1" aria-label="Toggle password visibility">Show</button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
                        @endif
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary">Sign in</button>
                    </div>

                    <div class="text-center mb-3">
                        <span class="small text-muted">or continue with</span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-light flex-fill social-btn">
                            <img src="https://cdn.jsdelivr.net/npm/simple-icons@v11/icons/google.svg" alt="" width="18" class="me-2"> Google
                        </a>
                        <a href="#" class="btn btn-light flex-fill social-btn">
                            <img src="https://cdn.jsdelivr.net/npm/simple-icons@v11/icons/github.svg" alt="" width="18" class="me-2"> GitHub
                        </a>
                    </div>

                    <p class="text-center small mt-3 mb-0">Don't have an account? <a href="{{ route('login') }}">Sign up</a></p>
                </form>
            </div>

            <p class="text-center small text-muted mt-3">© {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        var pw = document.getElementById('password');
        if (!pw) return;
        if (pw.type === 'password') {
            pw.type = 'text';
            this.textContent = 'Hide';
        } else {
            pw.type = 'password';
            this.textContent = 'Show';
        }
    });
</script>
</body>
</html>
