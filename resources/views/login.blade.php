<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ACT Bootswatch App</title>

    <!-- Bootswatch Theme Integration -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-lux.min.css') }}">
</head>
<body class="bg-light">

    <div class="container-fluid vh-100">
        <div class="row h-100">
            
            <!-- Left Branding Column (Hidden on mobile) -->
            <div class="col-lg-6 d-none d-lg-flex bg-primary text-white flex-column justify-content-center align-items-center p-5 text-center">
                <h1 class="display-3 fw-bold mb-3">ACT APP</h1>
                <p class="lead text-light">Welcome back! Experience our modern dashboard built with Laravel and Bootswatch Lux.</p>
            </div>

            <!-- Right Login Form Column -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5">
                <div class="w-100" style="max-width: 420px;">
                    
                    <!-- App Logo / Title Heading -->
                    <div class="mb-4 text-center text-lg-start">
                        <h2 class="fw-bold text-uppercase">Sign In</h2>
                        <p class="text-muted small">Please enter your credentials to access your account.</p>
                    </div>

                    <!-- Optional Alert Message Placeholder -->
                    <div class="alert alert-info border-0 shadow-sm mb-4 small" role="alert">
                        Welcome! Please sign in using your registered account.
                    </div>

                    <form action="#" method="POST">
                        @csrf
                        
                        <!-- Email Input with Floating Label -->
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                            <label for="email">Email Address</label>
                        </div>

                        <!-- Password Input with Floating Label -->
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>

                        <!-- Remember Me Checkbox & Forgot Password Link -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label small" for="remember">
                                    Remember Me
                                </label>
                            </div>
                            <a href="#" class="text-decoration-none small">Forgot Password?</a>
                        </div>

                        <!-- Custom Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3">
                            LOG IN
                        </button>

                        <!-- Optional Social Login Placeholders -->
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-3">Or sign in with</p>
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-outline-dark btn-sm px-3">Google</button>
                                <button type="button" class="btn btn-outline-dark btn-sm px-3">GitHub</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>