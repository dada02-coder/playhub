<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nøøk</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #F53E3E;
            --secondary-color: #1a1a1a;
            --bg-dark: #0f0f0f;
            --text-light: #f0f0f0;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .auth-container {
            background: rgba(26, 26, 26, 0.95);
            border: 1px solid var(--primary-color);
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 8, 0, 0.46);
            padding: 2rem;
            width: 100%;
            max-width: 450px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #000;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #DC2626;
            border-color: #FF0000;
        }

        .form-control {
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: #fff;
        }

        .form-control:focus {
            background-color: #333;
            border-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 0 5px rgba(255, 81, 0, 0.5);
        }

        .nav-tabs .nav-link {
            color: #ccc;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            background-color: transparent;
            border-color: var(--primary-color);
            border-bottom-color: transparent;
        }

        .alert-error {
            color: #ff6b6b;
            background-color: rgba(255, 107, 107, 0.1);
            border-color: #ff6b6b;
        }

        .alert-success {
            color: #DC2626;
            background-color: rgba(0, 255, 136, 0.1);
            border-color: #FF0000;
        }
    </style>
</head>

<body>

    <div class="auth-container">
        <h3 class="text-center mb-4"><span style="color: var(--primary-color)">Nøøk</span> Access</h3>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error" role="alert">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['register_error'])): ?>
            <div class="alert alert-error" role="alert">
                <?php echo htmlspecialchars($_GET['register_error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <ul class="nav nav-tabs mb-4" id="authTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login"
                    type="button" role="tab">Login</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button"
                    role="tab">Register</button>
            </li>
        </ul>

        <div class="tab-content" id="authTabsContent">
            <!-- Login Form -->
            <div class="tab-pane fade show active" id="login" role="tabpanel">
                <form action="auth_action.php" method="POST" autocomplete="off">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email or Username</label>
                        <input type="text" class="form-control" id="loginEmail" name="email" required
                            autocomplete="off" readonly
                            onfocus="this.removeAttribute('readonly');">
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" name="password" required
                            autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Log In</button>
                    </div>
                </form>
            </div>

            <!-- Register Form -->
            <div class="tab-pane fade" id="register" role="tabpanel">
                <form action="auth_action.php" method="POST" autocomplete="off">
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label for="registerEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="registerEmail" name="email" required
                            autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="registerPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="registerPassword" name="password" required
                            autocomplete="new-password">
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirm_password"
                            required autocomplete="new-password">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>