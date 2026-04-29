<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abaca Trading — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2d6a4f;
            --primary-dark: #1b4332;
            --accent: #f4c430;
        }
        body {
            min-height: 100vh;
            display: flex;
            background: #f8f9f4;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-left {
            background: var(--primary-dark);
            width: 42%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(244,196,48,0.08);
            top: -60px; left: -60px;
        }
        .login-left::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(244,196,48,0.06);
            bottom: -40px; right: -40px;
        }
        .login-left .brand {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .login-left .brand-icon {
            width: 72px; height: 72px;
            background: var(--accent);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary-dark);
            margin: 0 auto 20px;
        }
        .login-left .brand-title {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
        }
        .login-left .brand-sub {
            color: var(--accent);
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }
        .login-left .brand-quote {
            color: rgba(255,255,255,0.45);
            font-size: 0.82rem;
            font-style: italic;
            margin-top: 32px;
            text-align: center;
            line-height: 1.6;
        }
        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
        .login-box h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 4px;
        }
        .login-box .sub {
            color: #888;
            font-size: 0.88rem;
            margin-bottom: 32px;
        }
        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
        }
        .form-control {
            border: 1px solid #dde8d8;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }
        .btn-login {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 0.95rem;
            font-weight: 600;
            width: 100%;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: var(--primary-dark);
            color: #fff;
        }
        .divider {
            text-align: center;
            color: #aaa;
            font-size: 0.82rem;
            margin: 16px 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #e0e0e0;
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .btn-register {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        .btn-register:hover {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-left">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-stack"></i>
            </div>
            <div class="brand-title">Abaca Trading</div>
            <div class="brand-sub">Fiber to Market</div>
            <div class="brand-quote">
                "Quality fiber begins<br>with knowing every<br>bale you have stored."
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <h2>Welcome Back</h2>
            <div class="sub">Sign in to manage your inventory</div>

            @if(session('status'))
                <div class="alert alert-success mb-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div class="divider">or</div>
            <a href="{{ route('register') }}" class="btn-register">Create Account</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"></script>
</body>
</html>