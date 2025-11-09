<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restaurant POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
    :root {
        --primary-color: #e63946;
        --primary-dark: #c1121f;
        --secondary-color: #f1faee;
        --accent-color: #a8dadc;
        --dark-color: #1d3557;
        --light-color: #f8f9fa;
    }

    body {
        background: linear-gradient(135deg, var(--dark-color) 0%, #457b9d 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .login-container {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .login-left {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-left h2 {
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    .login-left p {
        opacity: 0.9;
        line-height: 1.6;
    }

    .features-list {
        margin-top: 2rem;
    }

    .features-list li {
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
    }

    .features-list i {
        margin-right: 10px;
        font-size: 1.2rem;
    }

    .login-right {
        padding: 3rem;
    }

    .brand-logo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .brand-logo h1 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .brand-logo p {
        color: var(--dark-color);
        font-size: 1rem;
        opacity: 0.7;
    }

    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(230, 57, 70, 0.25);
    }

    .input-group-text {
        background-color: white;
        border: 1px solid #dee2e6;
        cursor: pointer;
        transition: all 0.3s;
    }

    .input-group-text:hover {
        background-color: var(--secondary-color);
    }

    .btn-login {
        background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
        border: none;
        color: white;
        padding: 0.75rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 2rem 0;
    }

    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #dee2e6;
    }

    .divider span {
        padding: 0 1rem;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .footer-links {
        text-align: center;
        margin-top: 2rem;
        font-size: 0.9rem;
    }

    .footer-links a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-links a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .login-left {
            padding: 2rem;
        }

        .login-right {
            padding: 2rem;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="login-container">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <div class="login-left">
                                <h2>Restaurant POS System</h2>
                                <p>Sistem Point of Sales modern yang dirancang khusus untuk restaurant dan bisnis
                                    katering dengan fitur lengkap untuk mengoptimalkan operasional Anda.</p>

                                <ul class="features-list list-unstyled">
                                    <li><i class="bi bi-check-circle-fill"></i> Manajemen pesanan dan meja</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Laporan penjualan real-time</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Manajemen inventori bahan baku</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Integrasi dengan kitchen display</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Analisis menu terpopuler</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="login-right">
                                <div class="brand-logo">
                                    <h1>RestoPOS</h1>
                                    <p>Point of Sales untuk Restaurant & Katering</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="email"
                                            placeholder="nama@restaurant.com" required autofocus>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password" name="password" class="form-control"
                                                id="password-input" placeholder="Masukkan password" required>
                                            <span class="input-group-text" id="toggle-password">
                                                <i class="bi bi-eye" id="eye-icon"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="remember">
                                        <label class="form-check-label" for="remember">Ingat saya</label>
                                    </div>

                                    <button type="submit" class="btn btn-login w-100 mb-3">Login</button>

                                    <div class="divider">
                                        <span>Atau login dengan</span>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <button type="button" class="btn btn-outline-secondary w-100">
                                                <i class="bi bi-google"></i> Google
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <button type="button" class="btn btn-outline-primary w-100">
                                                <i class="bi bi-facebook"></i> Facebook
                                            </button>
                                        </div>
                                    </div>

                                    <div class="footer-links">
                                        <a href="#">Lupa password?</a> •
                                        <a href="#">Butuh bantuan?</a> •
                                        <a href="#">Hubungi admin</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password-input');
        const eyeIcon = document.getElementById('eye-icon');

        togglePassword.addEventListener('click', function(e) {
            e.preventDefault();

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            // Toggle icon
            if (isPassword) {
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });
    });
    </script>
</body>

</html>