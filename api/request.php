<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_name'])){
    header("Location: student-login.php");
    exit();
}

$tutor_id = $_GET['tutor_id'];

if(isset($_POST['send'])){

    $student_name = $_SESSION['student_name'];
    $student_email = $_SESSION['student_email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO requests
    (student_name, student_email, tutor_id, message)
    VALUES
    ('$student_name','$student_email','$tutor_id','$message')";

    mysqli_query($conn, $sql);

    echo "<script>
            alert('Request Sent to Tutor!');
            window.location='student-dashboard.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Send Request</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">

    <h1 class="text-2xl font-bold text-blue-600 mb-4">
        Send Request to Tutor
    </h1>

    <form method="POST">

        <textarea name="message"
                  placeholder="Write your message..."
                  class="w-full border p-3 rounded-lg"
                  required></textarea>

        <button type="submit" name="send"
                class="w-full mt-4 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">

            Send Request

        </button>

    </form>

</div>

</body>
</html>