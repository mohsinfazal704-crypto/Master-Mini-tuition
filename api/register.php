<?php
include 'db.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $cnic = $_POST['cnic'];
    $gender = $_POST['gender'];
    $qualification = $_POST['qualification'];
    $subject = $_POST['subject'];
    $city = $_POST['city'];
    $experience = $_POST['experience'];
    $weekly_fee = $_POST['weekly_fee'];
    $monthly_fee = $_POST['monthly_fee'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // =========================
    // VIDEO UPLOAD FIX ONLY
    // =========================
    $video_path = "";

    if(isset($_FILES['intro_video']) && $_FILES['intro_video']['error'] == 0){

        $upload_dir = "uploads/videos/";

        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }

        $tmp = $_FILES['intro_video']['tmp_name'];

        // SAFE UNIQUE FILE NAME (NO OVERWRITE EVER)
        $ext = pathinfo($_FILES['intro_video']['name'], PATHINFO_EXTENSION);
        $video_name = uniqid('vid_', true) . '.' . $ext;

        $video_path = $upload_dir . $video_name;

        if(!move_uploaded_file($tmp, $video_path)){
            die("Upload failed!");
        }
    }

    // check email
    $check = mysqli_query($conn, "SELECT * FROM tutors WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered!";
    }
    else{

        $sql = "INSERT INTO tutors
        (fullname,email,phone,cnic,gender,
        qualification,subject,city,experience,
        weekly_fee,monthly_fee,password,intro_video)

        VALUES

        ('$fullname','$email','$phone','$cnic','$gender',
        '$qualification','$subject','$city','$experience',
        '$weekly_fee','$monthly_fee','$password','$video_path')";

        if(mysqli_query($conn,$sql)){
            echo "<script>
                    alert('Registration Successful');
                    window.location='login.php';
                  </script>";
        }
        else{
            $error = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tutor Registration</title>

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

select.field-input option{
    color: #111;
}

input[type="file"].field-input{
    border-radius: 1rem !important;
    color: rgba(255, 255, 255, 0.85) !important;
}

input[type="file"].field-input::file-selector-button{
    background: rgba(255, 255, 255, 0.25);
    color: #fff;
    border: none;
    border-radius: 9999px;
    padding: 0.4rem 1rem;
    margin-right: 0.75rem;
    cursor: pointer;
}

input[type="file"].field-input::file-selector-button:hover{
    background: rgba(255, 255, 255, 0.4);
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
</style>

</head>

<body class="min-h-screen flex items-center justify-center py-10 px-4">

<div class="glass-card rounded-3xl p-10 w-full max-w-4xl">

    <!-- Back Button -->
    <div class="mb-6">
        <a href="dashboard.php"
           class="back-btn inline-block px-5 py-2 rounded-lg transition">
            ← Back
        </a>
    </div>

    <!-- Heading -->
    <div class="text-center mb-8 heading-text">

        <div class="text-5xl mb-2">🧑‍🏫</div>

        <h1 class="text-4xl font-bold text-blue-600">
            Tutor Registration
        </h1>

        <p class="text-gray-500 mt-2">
            Join Mini-Tuition and start earning.
        </p>

    </div>

    <!-- Error Message -->
    <?php
    if(isset($error)){
        echo "<div class='bg-red-100 text-red-700 p-3 rounded-lg mb-5'>
                $error
              </div>";
    }
    ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="grid md:grid-cols-2 gap-5">

            <div class="field-group">
                <label class="font-semibold">Full Name</label>
                <input type="text" name="fullname" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Email</label>
                <input type="email" name="email" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Phone</label>
                <input type="text" name="phone" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">CNIC</label>
                <input type="text" name="cnic" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Gender</label>
                <select name="gender" class="field-input w-full border rounded-lg p-3 mt-2">
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <div class="field-group">
                <label class="font-semibold">Qualification</label>
                <input type="text" name="qualification" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Subject</label>
                <input type="text" name="subject" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">City</label>
                <input type="text" name="city" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Experience</label>
                <input type="text" name="experience" class="field-input w-full border rounded-lg p-3 mt-2">
            </div>

            <div class="field-group">
                <label class="font-semibold">Weekly Charges (PKR)</label>
                <input type="number" name="weekly_fee" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="field-group">
                <label class="font-semibold">Monthly Charges (PKR)</label>
                <input type="number" name="monthly_fee" class="field-input w-full border rounded-lg p-3 mt-2" required>
            </div>

            <div class="md:col-span-2 field-group">
                <label class="font-semibold">Intro Video (Max 2 Minutes)</label>
                <input type="file"
                       name="intro_video"
                       accept="video/*"
                       class="field-input w-full border rounded-lg p-3 mt-2">
            </div>

        </div>

        <div class="mt-5 field-group">
            <label class="font-semibold">Password</label>
            <input type="password" name="password" class="field-input w-full border rounded-lg p-3 mt-2" required>
        </div>

        <button type="submit"
                name="register"
                class="submit-btn w-full text-white py-4 rounded-xl mt-8 text-lg font-semibold">
            Register as Tutor
        </button>

    </form>

    <p class="text-center mt-6 login-link">

        Already have an account?

        <a href="login.php"
           class="font-semibold hover:underline">

            Login Here

        </a>

    </p>

</div>

</body>
</html>