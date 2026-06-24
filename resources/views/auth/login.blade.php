<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Realestate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(to right, #fafafaff, #8b5cf6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem; /* for small devices */
        }

        .card-login {
            border-radius: 1.5rem;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: fadeIn 0.8s ease-in-out;
        }

        .card-header-login {
            background: linear-gradient(to right, #4f46e5, #8b5cf6);
            color: white;
            text-align: center;
            padding: 2rem 1rem;
        }

        .card-header-login h2 {
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .card-header-login p {
            margin: 0;
        }

        .form-floating>.form-control:focus ~ label {
            opacity: 1;
            transform: scale(.85) translateY(-1.5rem) translateX(.15rem);
        }

        .btn-primary {
            background: #4f46e5;
            border: none;
        }

        .btn-primary:hover {
            background: #3b36c4;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .card-login {
                padding: 1.5rem;
                max-width: 100%;
            }
            .card-header-login {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="card card-login">
        <div class="card-header-login">
            <h2>Welcome!</h2>
            <p>Sign in to your account</p>
        </div>
        <div class="card-body p-4 p-md-5">

            <!-- Session Status -->
            @if(session('status'))
                <div class="alert alert-success small">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-floating mb-3">
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Email" required autofocus>
                    <label for="email">Email</label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-floating mb-3">
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                    <label for="password">Password</label>

                    <button type="button"
                            id="togglePassword"
                            class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent"
                            style="z-index:10;">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-4">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember_me">
                    <label class="form-check-label" for="remember_me">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold mb-3">Log In</button>

            </form>
            <div class="bottom-text">
                Do not have an agent profile?
                <a href="{{ route('register') }}">
                    Create Account
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', () => {
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>
