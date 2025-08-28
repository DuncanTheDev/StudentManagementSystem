<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/admin/Dashboard.php");

// Redirect if not an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$dashboard = new Dashboard($db);

$totalCourses = $dashboard->getTotalCourses();
$totalAdmin = $dashboard->getTotalAdmins();
$totalStudents = $dashboard->getTotalStudents();
$totalTeachers = $dashboard->getTotalTeachers();
$recentActivities = $dashboard->getRecentActivities($_SESSION['user_id'], 5);

// Helper function to display friendly time elapsed strings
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
    <title>Course Management</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../assets/style/styles.css">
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
                        <a href="../admin/dashboard.php" class="menu-link">
                            <span class="material-symbols-outlined">home</span>
                            <span class="menu-label">Dashboard</span>
                        </a> 
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../admin/accountManagement.php" class="menu-link">
                            <span class="material-symbols-outlined">group</span>
                            <span class="menu-label">Account Management</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../admin/courseManagement.php" class="menu-link">
                            <span class="material-symbols-outlined">content_paste</span>
                            <span class="menu-label">Course Management</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../admin/subjectManagement.php" class="menu-link">
                            <span class="material-symbols-outlined">subject</span>
                            <span class="menu-label">Subject Management</span>
                        </a>
                    </li>
                </ul>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="../admin/enrollmentManagement.php" class="menu-link">
                            <span class="material-symbols-outlined">how_to_reg</span>
                            <span class="menu-label">Enrollment Management</span>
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
        <!-- Dashboard Cards -->
        <main class="main-content">
            <h1>Dashboard</h1>
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalCourses; ?></div>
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
                            <div class="card-value"><?php echo $totalTeachers; ?></div>
                            <div class="card-label">Total Teachers</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">person</span>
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
                            <span class="material-symbols-outlined">school</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-value"><?php echo $totalAdmin; ?></div>
                            <div class="card-label">Total Admins</div>
                        </div>
                        <div class="card-icon">
                            <span class="material-symbols-outlined">library_books</span>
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