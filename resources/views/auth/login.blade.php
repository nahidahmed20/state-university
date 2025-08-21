<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | State University of Bangladesh</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #66eac9, #2edf7d); /* Purple to Blue */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }


        .login-container {
            width: 100%;
            max-width: 450px;
            background: linear-gradient(135deg, #667eea, #764ba2); 
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            color: white; 
        }


        .login-header {
            background-color: #07bac7;
            padding: 30px 20px;
            text-align: center;
            color: #fff;
        }

        .login-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        .login-body {
            padding: 30px 25px;
        }

        .form-label {
            font-weight: 600;
            color: #ffffff;
        }

        .form-control {
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .default-btn {
            background-color: #3cff00;
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .default-btn:hover {
            background-color: #00ace0;
        }

        .forgot-link {
            font-size: 14px;
            color: #ffffff;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .branding-text {
            font-size: 15px;
            margin-top: 6px;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h2>State University of Bangladesh</h2>
            <p class="branding-text text-white">Staff Login Portal</p>
        </div>

        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email or Phone</label>
                    <input type="text" class="form-control" id="email" name="email" required autofocus>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <div class="d-grid">
                    <button type="submit" class="default-btn">Log In</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
