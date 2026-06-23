<?php
session_start();
include 'db.php'; // Includes your XAMPP connection to the mini_tuition database

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        // Query the admin table built inside phpMyAdmin
        $query = "SELECT * FROM `admin` WHERE `email` = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $admin = mysqli_fetch_assoc($result);
            
            // ── REPLACED HERE: Direct plaintext password check for testing ──
            if ($password === 'admin123') { 
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_name'] = 'System Administrator';
                
                header("Location: admindashboard.php");
                exit();
            } else {
                $error = "Incorrect password entry.";
            }
            // ───────────────────────────────────────────────────────────────
            
        } else {
            $error = "No admin account found with that email.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Mini-Tuition</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            position: relative;
            color: #ffffff;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 1;
        }

        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 460px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .back-btn-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s, transform 0.2s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }

        .logo-circle {
            width: 100px;
            height: 100px;
            background-color: #e5bfae;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }

        .login-heading {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
            text-align: center;
        }

        .login-subheading {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 32px;
            text-align: center;
        }

        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 20px;
            width: 100%;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.95);
            padding-left: 4px;
        }

        .form-input {
            width: 100%;
            padding: 14px 22px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50px;
            color: #ffffff;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: background 0.2s, border-color 0.2s;
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #e5bfae;
            border: none;
            border-radius: 50px;
            color: #212529;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
            margin-top: 10px;
            font-family: inherit;
        }

        .btn-submit:hover {
            background-color: #dbb09e;
            transform: translateY(-1px);
        }

        .form-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }

        .form-footer a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.25);
            border: 1px solid rgba(239, 68, 68, 0.45);
            color: #fca5a5;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="login-container">
        
        <div class="back-btn-wrapper">
            <a href="dashboard.php" class="back-btn">← Back</a>
        </div>

        <div class="logo-circle">MT</div>

        <h1 class="login-heading">Admin Login</h1>
        <p class="login-subheading">Welcome back to Mini-Tuition</p>

        <?php if (!empty($error)): ?>
            <div class="error-msg">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="login-form">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" required autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="form-footer">
            Don't have an account? <a href="dashboard.php">Register Here</a>
        </div>

    </div>

</body>
</html>