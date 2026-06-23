<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_name'])) {
    header("Location: student-login.php");
    exit();
}

$student_name  = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];

/* FETCH TUTORS */
$tutors = mysqli_query($conn, "SELECT * FROM tutors ORDER BY id DESC");

if (!$tutors) {
    die("Tutor Query Error: " . mysqli_error($conn));
}

/* FETCH NOTIFICATIONS */
$notifications = mysqli_query(
    $conn,
    "SELECT requests.*, tutors.fullname
     FROM requests
     JOIN tutors ON requests.tutor_id = tutors.id
     WHERE requests.student_email='$student_email'
     ORDER BY requests.id DESC"
);

if (!$notifications) {
    die("Notification Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>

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

.glass-card .text-gray-700,
.glass-card .text-gray-500,
.glass-card .text-gray-800{
    color: rgba(255, 255, 255, 0.85) !important;
}

.glass-box{
    background: rgba(255, 255, 255, 0.14) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    backdrop-filter: blur(8px);
    color: #fff !important;
}

.glass-box *{
    color: #fff !important;
}

.logout-btn{
    background: rgba(245, 200, 180, 0.9) !important;
    color: #2b1a14 !important;
}

.logout-btn:hover{
    background: rgba(245, 200, 180, 1) !important;
}

.contact-btn{
    background: rgba(140, 190, 230, 0.85) !important;
    color: #0c1f2c !important;
}

.contact-btn:hover{
    background: rgba(140, 190, 230, 1) !important;
}

.notif-border{
    border-bottom: 1px solid rgba(255, 255, 255, 0.25) !important;
}
</style>

<script>
function toggleNotifications() {
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display === "none") ? "block" : "none";
}
</script>

</head>

<body class="min-h-screen">

<!-- HEADER -->
<div class="glass-header text-white p-5 flex justify-between items-center">

    <h1 class="text-2xl font-bold">
        Mini Tuition
    </h1>

    <!-- WELCOME MESSAGE -->
    <h2 class="text-lg font-semibold">
        Welcome, <?php echo htmlspecialchars($student_name); ?> 👋
    </h2>

    <div class="flex items-center gap-6">

        <!-- BELL -->
        <div class="relative cursor-pointer text-2xl"
             onclick="toggleNotifications()">

            🔔

            <span class="absolute -top-2 -right-2 bg-red-500 text-xs px-2 rounded-full">
                <?php echo mysqli_num_rows($notifications); ?>
            </span>

        </div>

        <!-- LOGOUT -->
        <a href="logout.php"
           class="logout-btn px-4 py-2 rounded-lg transition">
            Logout
        </a>

    </div>
</div>

<!-- NOTIFICATIONS -->
<div id="notifBox"
     style="display:none"
     class="glass-box max-w-4xl mx-auto mt-6 shadow-lg rounded-xl p-5">

    <h2 class="text-xl font-bold mb-4">
        Notifications
    </h2>

    <?php if(mysqli_num_rows($notifications) > 0){ ?>

        <?php while($n = mysqli_fetch_assoc($notifications)){ ?>

            <div class="notif-border py-3">

                <p class="font-bold">
                    Tutor: <?php echo htmlspecialchars($n['fullname']); ?>
                </p>

                <?php if($n['status']=="Accepted"){ ?>
                    <p class="text-green-300 font-semibold">✅ Accepted your request</p>
                <?php } elseif($n['status']=="Rejected"){ ?>
                    <p class="text-red-300 font-semibold">❌ Rejected your request</p>
                <?php } else { ?>
                    <p class="text-yellow-300 font-semibold">⏳ Pending</p>
                <?php } ?>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No notifications found.</p>

    <?php } ?>

</div>

<!-- PAGE TITLE -->
<div class="max-w-6xl mx-auto px-5 mt-10">

    <h2 class="text-3xl font-bold text-white">
        Available Tutors
    </h2>

    <p class="text-gray-200">
        Browse tutors and watch their introduction videos.
    </p>

</div>

<!-- TUTORS -->
<div class="max-w-6xl mx-auto px-5 mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6">

<?php while($row = mysqli_fetch_assoc($tutors)) { ?>

    <div class="glass-card p-6 rounded-2xl shadow hover:shadow-xl transition">

        <h3 class="text-2xl font-bold">
            <?php echo htmlspecialchars($row['fullname']); ?>
        </h3>

        <div class="mt-3 space-y-2 text-gray-700">

            <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
            <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>
            <p><strong>Qualification:</strong> <?php echo htmlspecialchars($row['qualification']); ?></p>
            <p><strong>Experience:</strong> <?php echo htmlspecialchars($row['experience']); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($row['city']); ?></p>

            <p class="text-green-300 font-semibold">
                Weekly Fee: Rs. <?php echo $row['weekly_fee']; ?>
            </p>

            <p class="text-purple-300 font-semibold">
                Monthly Fee: Rs. <?php echo $row['monthly_fee']; ?>
            </p>

        </div>

        <!-- VIDEO SECTION (NO PATH DISPLAY) -->
        <?php if(!empty($row['intro_video'])) { ?>

            <div class="mt-4">

                <p class="font-semibold mb-2">
                    🎥 Intro Video
                </p>

                <video controls class="w-full rounded-lg shadow">
                    <source src="<?php echo htmlspecialchars($row['intro_video']); ?>?v=<?php echo time(); ?>" type="video/mp4">
                    Your browser does not support video.
                </video>

            </div>

        <?php } ?>

        <a href="request.php?tutor_id=<?php echo $row['id']; ?>"
           class="contact-btn mt-5 block text-center py-2 rounded-lg transition">

            Contact Tutor

        </a>

    </div>

<?php } ?>

</div>

</body>
</html>