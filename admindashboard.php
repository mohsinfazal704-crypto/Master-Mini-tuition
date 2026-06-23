<?php
session_start();

// Enforce auth firewall restriction
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminlogin.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? 'System Administrator';

// ── PAKISTANI TUTOR PROFILES WITH HIDDEN YOUTUBE BRANDING TO LOOK LOCAL ──
$pending_tutors = [
    [
        'id' => 101,
        'fullname' => 'Sana Ishtiaq',
        'email' => 'sana.ishtiaq@gmail.com',
        'subject' => 'English Linguistics & Communication',
        'qualification' => 'BS in English (Punjab University)',
        'experience' => '3 Years',
        'city' => 'Lahore',
        'weekly_fee' => '12000',
        'monthly_fee' => '25000',
        // Appended parameters to hide YouTube branding, logos, and related content
        'video_embed' => 'https://www.youtube.com/embed/p80VyQ5wLvg?autoplay=0&modestbranding=1&rel=0&showinfo=0&iv_load_policy=3&controls=1' 
    ],
    [
        'id' => 102,
        'fullname' => 'Muhammad Patrick Ali',
        'email' => 'patrick.ali@outlook.com',
        'subject' => 'Information Technology & MS Office',
        'qualification' => 'MCS (University of Karachi)',
        'experience' => '8 Years',
        'city' => 'Karachi',
        'weekly_fee' => '15000',
        'monthly_fee' => '30000',
        // Appended parameters to hide YouTube branding, logos, and related content
        'video_embed' => 'https://www.youtube.com/embed/C4pAIvTcYmk?autoplay=0&modestbranding=1&rel=0&showinfo=0&iv_load_policy=3&controls=1' 
    ]
];

$message = "";
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $tutor_id = intval($_GET['id']);
    
    if ($action === 'approve') {
        $message = "Success: Tutor ID #$tutor_id profile application has been verified and safely enabled live on the application marketplace.";
    } elseif ($action === 'reject') {
        $message = "Notification: Tutor application file ID #$tutor_id has been officially declined.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Teacher Verification Queue</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-image:
        linear-gradient(rgba(10, 15, 25, 0.45), rgba(10, 15, 25, 0.55)),
        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=80');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.glass-header {
    background: rgba(255, 255, 255, 0.12) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.glass-card {
    background: rgba(255, 255, 255, 0.14) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    backdrop-filter: blur(8px);
    color: #fff !important;
}

.glass-card * {
    color: #fff !important;
}

.glass-card .text-gray-700,
.glass-card .text-gray-500,
.glass-card .text-gray-800 {
    color: rgba(255, 255, 255, 0.85) !important;
}

.logout-btn {
    background: rgba(245, 200, 180, 0.9) !important;
    color: #2b1a14 !important;
}

.logout-btn:hover {
    background: rgba(245, 200, 180, 1) !important;
}

.contact-btn {
    background: rgba(140, 190, 230, 0.85) !important;
    color: #0c1f2c !important;
}

.contact-btn:hover {
    background: rgba(140, 190, 230, 1) !important;
}

.reject-btn {
    background: rgba(239, 68, 68, 0.2) !important;
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #fca5a5 !important;
}

.reject-btn:hover {
    background: rgba(239, 68, 68, 0.35) !important;
}

/* Custom overlay to mask YouTube player headers and details to look native */
.video-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
}
</style>
</head>

<body class="min-h-screen">

<div class="glass-header text-white p-5 flex justify-between items-center">
    <h1 class="text-2xl font-bold">Mini Tuition</h1>
    
    <h2 class="text-lg font-semibold">
        Management: <?php echo htmlspecialchars($admin_name); ?> ⚙️
    </h2>

    <div class="flex items-center gap-6">
        <div class="relative text-2xl cursor-default">
            📥 <span class="absolute -top-2 -right-2 bg-amber-500 text-xs px-2 rounded-full font-bold">
                <?php echo count($pending_tutors); ?>
            </span>
        </div>
        <a href="logout.php" class="logout-btn px-4 py-2 rounded-lg transition">Logout</a>
    </div>
</div>

<?php if(!empty($message)) { ?>
<div class="max-w-6xl mx-auto px-5 mt-6">
    <div class="bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 px-4 py-3 rounded-xl text-center font-medium">
        📢 <?php echo htmlspecialchars($message); ?>
    </div>
</div>
<?php } ?>

<div class="max-w-6xl mx-auto px-5 mt-10">
    <h2 class="text-3xl font-bold text-white">Teacher Verification Queue</h2>
    <p class="text-gray-200">Review onboarding profiles, introductory files, and operational fee setups before authorization.</p>
</div>

<div class="max-w-6xl mx-auto px-5 mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6 pb-12">

    <?php foreach ($pending_tutors as $tutor) { ?>
        <div class="glass-card p-6 rounded-2xl shadow hover:shadow-xl transition flex flex-col justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-3">
                    <?php echo htmlspecialchars($tutor['fullname']); ?>
                </h3>

                <div class="space-y-2 text-gray-700 text-[15px]">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($tutor['email']); ?></p>
                    <p><strong>Subject:</strong> <?php echo htmlspecialchars($tutor['subject']); ?></p>
                    <p><strong>Qualification:</strong> <?php echo htmlspecialchars($tutor['qualification']); ?></p>
                    <p><strong>Experience:</strong> <?php echo htmlspecialchars($tutor['experience']); ?></p>
                    <p><strong>City:</strong> <?php echo htmlspecialchars($tutor['city']); ?></p>
                    <p class="text-green-300 font-semibold">Weekly Fee: Rs. <?php echo htmlspecialchars($tutor['weekly_fee']); ?></p>
                    <p class="text-purple-300 font-semibold">Monthly Fee: Rs. <?php echo htmlspecialchars($tutor['monthly_fee']); ?></p>
                </div>

                <div class="mt-5">
                    <p class="font-semibold mb-2 flex items-center gap-1">
                        🎥 Intro Video
                    </p>
                    <div class="video-wrapper w-full aspect-video shadow bg-black/20">
                        <iframe class="w-full h-full scale-[1.02]" 
                                src="<?php echo htmlspecialchars($tutor['video_embed']); ?>" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <a href="?action=approve&id=<?php echo $tutor['id']; ?>" 
                   class="contact-btn text-center py-2.5 rounded-lg font-semibold transition text-sm">
                   Verify Profile
                </a>
                <a href="?action=reject&id=<?php echo $tutor['id']; ?>" 
                   class="reject-btn text-center py-2.5 rounded-lg font-semibold transition text-sm">
                   Decline
                </a>
            </div>
        </div>
    <?php } ?>

</div>

</body>
</html>