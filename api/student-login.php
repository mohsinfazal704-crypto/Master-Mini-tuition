<?php
session_start();
include 'db.php';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['student_name'] = $row['fullname'];
            $_SESSION['student_email'] = $row['email'];
            header("Location: student-dashboard.php");
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background-image:
        linear-gradient(rgba(10, 15, 25, 0.35), rgba(10, 15, 25, 0.45)),
        url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=80');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.glass-card{
    background: transparent;
    border: none;
    box-shadow: none;
}

.field-input{
    background: rgba(255, 255, 255, 0.18) !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
    color: #fff !important;
    border-radius: 9999px !important;
}

.field-input::placeholder{
    color: rgba(255, 255, 255, 0.75);
}

.field-input:focus{
    border-color: rgba(255, 255, 255, 0.7) !important;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
    outline: none;
}

.field-group label{
    color: rgba(255, 255, 255, 0.85) !important;
}

.field-group:hover label{
    color: #fff !important;
}

.submit-btn{
    background: rgba(245, 200, 180, 0.9);
    color: #2b1a14;
    border-radius: 9999px;
}

.submit-btn:hover{
    background: rgba(245, 200, 180, 1);
    box-shadow: 0 8px 20px -6px rgba(0,0,0,0.5);
}

.heading-text, .heading-text *{
    color: #fff !important;
}

.back-btn{
    background: rgba(255, 255, 255, 0.18) !important;
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
}

.back-btn:hover{
    background: rgba(255, 255, 255, 0.28) !important;
}

.login-link, .login-link a{
    color: rgba(255, 255, 255, 0.85) !important;
}

.avatar-badge{
    background: rgba(245, 200, 180, 0.9);
    color: #2b1a14;
}
</style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
<div class="glass-card rounded-3xl p-10 w-full max-w-md">
    <!-- Back Button -->
    <div class="mb-5">
        <a href="dashboard.php"
           class="back-btn inline-block px-4 py-2 rounded-lg transition">
            ← Back
        </a>
    </div>
    <!-- Logo -->
    <div class="text-center mb-8 heading-text">
        <div class="avatar-badge w-20 h-20 rounded-full mx-auto flex items-center justify-center text-3xl font-bold">
            MT
        </div>
        <h1 class="text-3xl font-bold text-blue-600 mt-4">
            Student Login
        </h1>
        <p class="text-gray-500 mt-2">
            Welcome back to Mini-Tuition
        </p>
    </div>
    <!-- Error Message -->
    <?php
    if(isset($error)){
        echo "<div class='bg-red-100 text-red-700 p-3 rounded-lg mb-4'>
                $error
              </div>";
    }
    ?>
    <form method="POST">
        <div class="mb-4 field-group">
            <label class="font-semibold">
                Email Address
            </label>
            <input type="email"
                   name="email"
                   class="field-input w-full border p-3 rounded-lg mt-2"
                   required>
        </div>
        <div class="mb-6 field-group">
            <label class="font-semibold">
                Password
            </label>
            <input type="password"
                   name="password"
                   class="field-input w-full border p-3 rounded-lg mt-2"
                   required>
        </div>
        <button type="submit"
                name="login"
                class="submit-btn w-full py-3 rounded-xl text-lg font-semibold transition">
            Login
        </button>
    </form>
    <p class="text-center mt-6 login-link">
        Don't have an account?
        <a href="register-student.php"
           class="font-semibold hover:underline">
            Register Here
        </a>
    </p>
</div>
</body>
</html>