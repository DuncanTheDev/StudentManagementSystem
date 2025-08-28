<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/student/Dashboard.php");

// Redirect if not an student
if ($_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$dashboard = new StudentDashboard($db);
$studentID = $_SESSION['user_id'];
$totalSubject = $dashboard->getTotalSubjects($studentID);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../assets/style/styles.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <header class="sidebar-header">
                <img src="../assets/images/DashboardLogo.png" alt="Tafe Logo" class = "logo">
                <button class="sidebar-toggle">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
            </header>
            <div class="sidebar-content">
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../student/dashboard.php" class="menu-link">
                            <span class="material-symbols-outlined">home</span>
                            <span class="menu-label">Dashboard</span>
                        </a> 
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../student/mySubjects.php" class="menu-link">
                            <span class="material-symbols-outlined">content_paste</span>
                            <span class="menu-label">My Subjects</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="sidebar-footer">
                <a href="../include/logout.php" class="menu-link">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="menu-label">Log out</span>
                </a>
            </div>
        </aside>
        <main class="main-content">
            <h1>Dashboard</h1>
            <div class="dashboard-cards">
                <div class="student-card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalSubject; ?><div>
                            <div class="card-label">Total Subjects</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">book</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="../include/script.js"></script>
</body>
</html>