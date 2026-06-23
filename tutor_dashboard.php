<?php
session_start();
include 'db.php';
if(!isset($_SESSION['tutor'])){
    header("Location: login.php");
    exit();
}
$tutor_email = $_SESSION['email'];
// get tutor id
$tutor_data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM tutors WHERE email='$tutor_email'")
);
$tutor_id = $tutor_data['id'];
// get requests
$requests = mysqli_query($conn,
"SELECT * FROM requests WHERE tutor_id='$tutor_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tutor Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background-image:
        linear-gradient(rgba(10, 15, 25, 0.45), rgba(10, 15, 25, 0.55)),
        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=80');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.glass-header{
    background: rgba(255, 255, 255, 0.12) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.glass-card{
    background: rgba(255, 255, 255, 0.14) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    backdrop-filter: blur(8px);
    color: #fff !important;
}

.glass-card *{
    color: #fff !important;
}

.glass-card .text-gray-600,
.glass-card .text-gray-700{
    color: rgba(255, 255, 255, 0.85) !important;
}

.logout-btn{
    background: rgba(245, 200, 180, 0.9) !important;
    color: #2b1a14 !important;
}

.logout-btn:hover{
    background: rgba(245, 200, 180, 1) !important;
}

.accept-btn{
    background: rgba(140, 220, 170, 0.85) !important;
    color: #0c2c17 !important;
}

.accept-btn:hover{
    background: rgba(140, 220, 170, 1) !important;
}

.reject-btn{
    background: rgba(240, 150, 150, 0.85) !important;
    color: #3a0d0d !important;
}

.reject-btn:hover{
    background: rgba(240, 150, 150, 1) !important;
}

.empty-msg{
    color: rgba(255, 255, 255, 0.9) !important;
}
</style>
</head>
<body class="min-h-screen">
<!-- HEADER -->
<div class="glass-header text-white p-5 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold">Tutor Dashboard</h1>
        <p class="text-blue-100">
            Welcome, <?php echo $_SESSION['tutor']; ?>
        </p>
    </div>
    <a href="logout.php"
       class="logout-btn px-4 py-2 rounded-lg transition">
        Logout
    </a>
</div>
<!-- TITLE -->
<div class="max-w-6xl mx-auto mt-10 px-5">
    <h2 class="text-3xl font-bold text-white">
        Student Requests
    </h2>
    <p class="text-gray-200 mt-2">
        Accept or reject student tuition requests
    </p>
</div>
<!-- REQUEST LIST -->
<div class="max-w-6xl mx-auto px-5 mt-8">
<?php if(mysqli_num_rows($requests) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($requests)) { ?>
        <div class="glass-card p-6 rounded-2xl shadow mb-5">
            <h3 class="text-2xl font-bold">
                <?php echo $row['student_name']; ?>
            </h3>
            <p class="text-gray-600">
                <?php echo $row['student_email']; ?>
            </p>
            <p class="mt-3 text-gray-700">
                <?php echo $row['message']; ?>
            </p>
            <!-- STATUS -->
            <div class="mt-3">
                <?php if($row['status'] == 'Pending'){ ?>
                    <span class="text-yellow-300 font-semibold">
                        ⏳ Pending
                    </span>
                <?php } elseif($row['status'] == 'Accepted'){ ?>
                    <span class="text-green-300 font-semibold">
                        ✅ Accepted
                    </span>
                <?php } else { ?>
                    <span class="text-red-300 font-semibold">
                        ❌ Rejected
                    </span>
                <?php } ?>
            </div>
            <!-- ACTION BUTTONS -->
            <?php if($row['status'] == 'Pending'){ ?>
                <div class="mt-4 flex gap-3">
                    <a href="update_request.php?id=<?php echo $row['id']; ?>&status=Accepted"
                       class="accept-btn px-4 py-2 rounded-lg transition">
                        Accept
                    </a>
                    <a href="update_request.php?id=<?php echo $row['id']; ?>&status=Rejected"
                       class="reject-btn px-4 py-2 rounded-lg transition">
                        Reject
                    </a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
<?php } else { ?>
    <p class="empty-msg text-lg">
        No student requests yet.
    </p>
<?php } ?>
</div>
</body>
</html>