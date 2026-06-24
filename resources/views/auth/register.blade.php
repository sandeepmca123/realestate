<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register | Realestate</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            body {
                background: linear-gradient(to right, #fafafaff, #8b5cf6);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 1rem;
            }

            .card-register {
                border-radius: 1.5rem;
                max-width: 450px;
                width: 100%;
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                overflow: hidden;
                animation: fadeIn 0.8s ease-in-out;
                background: white;
            }

            .card-header-register {
                background: linear-gradient(to right, #4f46e5, #8b5cf6);
                color: white;
                text-align: center;
                padding: 2rem 1rem;
            }

            .card-header-register h2 {
                margin-bottom: 0.5rem;
                font-weight: 700;
            }

            .card-header-register p {
                margin: 0;
                opacity: 0.9;
            }

            .btn-primary {
                background: #4f46e5;
                border: none;
                padding: 12px;
                font-weight: 600;
                border-radius: 10px;
            }

            .btn-primary:hover {
                background: #3b36c4;
            }

            .form-control {
                height: 50px;
                border-radius: 10px;
            }

            .bottom-text {
                text-align: center;
                font-size: 14px;
                margin-top: 20px;
            }

            .bottom-text a {
                color: #4f46e5;
                text-decoration: none;
                font-weight: 600;
            }

            .agent-box {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                padding: 16px;
                border-radius: 12px;
                text-align: center;
                margin-top: 25px;
            }

            .agent-box p {
                margin-bottom: 10px;
                font-size: 14px;
                color: #64748b;
            }

            .form-floating>.form-control:focus ~ label {
                opacity: 1;
                transform: scale(.85) translateY(-1.5rem) translateX(.15rem);
            }

            .btn-agent {
                border: 1px solid #4f46e5;
                color: #4f46e5;
                border-radius: 10px;
                padding: 10px 16px;
                text-decoration: none;
                display: inline-block;
                transition: 0.3s;
                font-weight: 600;
            }

            .btn-agent:hover {
                background: #4f46e5;
                color: white;
            }

            @keyframes fadeIn {
                0% {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 576px) {
                .card-register {
                    max-width: 100%;
                }

                .card-header-register {
                    padding: 1.5rem 1rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="card card-register">
            <div class="card-header-register">
                <h2>Create Account</h2>
                <p>Register your agent profile</p>
            </div>

            <!-- BODY -->
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NAME -->
                    <div class="form-floating mb-3">
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        <label for="name">Full Name</label>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="form-floating mb-3">
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        <label for="email">Email Address</label>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-floating mb-3">
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        <label for="password">Password</label>

                        <button type="button" id="togglePassword" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent"
                            style="z-index:10;"><i class="bi bi-eye"></i>
                        </button>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-floating mb-4">
                        <input type="password" id="c_password" name="password_confirmation" class="form-control" required>
                        <label for="c_password">Confirm Password</label>
                    </div>

                    <!-- SUBMIT -->
                    <button type="submit" class="btn btn-primary w-100">
                        Create Account
                    </button>
                </form>

                <!-- LOGIN -->
                <div class="bottom-text">
                    Already have an account?
                    <a href="{{ route('login') }}">
                        Login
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