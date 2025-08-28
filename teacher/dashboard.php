<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/teacher/Dashboard.php");

// Redirect if not an teacher
if ($_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$dashboard = new TeacherDashboard($db);
$teacherID = $_SESSION["user_id"];

$totalSubjectsAssign = $dashboard->getTotalSubjectsAssign($teacherID);
$totalStudents = $dashboard->getTotalStudents($teacherID);
$totalCoursesAssign = $dashboard->getTotalCourseAssign($teacherID);
$recentActivities = $dashboard->getRecentActivities($_SESSION['user_id'], 5);

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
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
        <!-- Sidebar navigation -->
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
                        <a href="../teacher/dashboard.php" class="menu-link">
                            <span class="material-symbols-outlined">home</span>
                            <span class="menu-label">Dashboard</span>
                        </a> 
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../teacher/mySubjects.php" class="menu-link">
                            <span class="material-symbols-outlined">group</span>
                            <span class="menu-label">My Subjects</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../teacher/studentList.php" class="menu-link">
                            <span class="material-symbols-outlined">content_paste</span>
                            <span class="menu-label">Student List</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../teacher/grade.php" class="menu-link">
                            <span class="material-symbols-outlined">subject</span>
                            <span class="menu-label">Enter Grades</span>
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
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalCoursesAssign; ?></div>
                            <div class="card-label">Total Courses</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">content_paste</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalSubjectsAssign; ?></div>
                            <div class="card-label">Total Subjects</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">book</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalStudents; ?></div>
                            <div class="card-label">Total Students</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Recent Activities Section -->
            <div class="recent-activities">
                <h2 class="activities-title">Recent Activities</h2>
                <?php while ($activity = $recentActivities->fetch_assoc()): ?>
                <li class="activity-item">
                    <div class="activity-icon">
                        <?php
                            // Set icon based on action
                            $icon = 'check_circle';
                            $actionLower = strtolower($activity['action']);
                            if (strpos($actionLower, 'add') !== false) $icon = 'group_add';
                            elseif (strpos($actionLower, 'update') !== false) $icon = 'content_copy';
                            elseif (strpos($actionLower, 'remove') !== false || strpos($actionLower, 'delete') !== false) $icon = 'remove_circle';
                        ?>
                        <span class="material-symbols-outlined"><?= $icon ?></span>
                        </div>
                        <div class="activity-info">
                            <div class="activity-name">
                                <?= htmlspecialchars($activity['action']) ?>: <?= htmlspecialchars($activity['description']) ?>
                            </div>
                        <div class="activity-time">
                            <?= time_elapsed_string($activity['timestamp']) ?>
                        </div>
                    </div>
                </li>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

    <script src="../include/script.js"></script>
</body>
</html>