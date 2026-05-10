<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Membership App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #1e7e34;
            --dark-green: #15652b;
            --light-green: #f0fdf4;
        }

        body {
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
        }

        .login-card {
            border: none;
            box-shadow: 0 10px 30px rgba(30, 126, 52, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        .login-header {
            background-color: var(--primary-green);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .login-header p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .login-body {
            padding: 40px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-green);
            margin-bottom: 10px;
        }

        .form-control {
            border-color: #e0e0e0;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(30, 126, 52, 0.25);
        }

        .btn-login {
            background-color: var(--primary-green);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 8px;
            width: 100%;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: var(--dark-green);
            color: white;
        }

        .btn-signup {
            background-color: transparent;
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            padding: 10px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 8px;
            width: 100%;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-signup:hover {
            background-color: var(--primary-green);
            color: white;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .home-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
        }

        .home-link:hover {
            text-decoration: underline;
        }

        .input-group-text {
            background-color: var(--light-green);
            border-color: #e0e0e0;
        }

        .invalid-feedback {
            display: block;
            margin-top: 5px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>🟢 ABC Membership</h1>
                <p>Secure Login</p>
            </div>

            <div class="login-body">
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>⚠️ Login Failed!</strong>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                               value="{{ old('username') }}" placeholder="Enter your username" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Enter your password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-login">
                        🔐 Login
                    </button>

                    <a href="{{ route('members.create', ['from' => 'signup']) }}" class="btn-signup">
                        📝 Sign Up
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
