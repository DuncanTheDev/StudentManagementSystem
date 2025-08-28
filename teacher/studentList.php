<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/teacher/student.php");

// Redirect if not an teacher
if ($_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$studentList = new Student($db);
$teacherID = $_SESSION['user_id'];

$student = $studentList->getStudents($teacherID);
$studentSearch = $_GET['studentList'] ?? '';

if(!empty($studentSearch)){
    $student = $studentList->searchStudents($teacherID, $studentSearch);
}else{
    $student = $studentList->getStudents($teacherID);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../assets/style/styles.css">
    <title>Student List</title>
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
            <header class="title">
                <h1>My Subjects</h1>
            </header>

            <div class="subject-list">
                <form class ="search-bar" method="get">
                    <input class ="search" type="search" name="studentList" id="studentListSearch" placeholder="Search">
                </form>
                <div class="studentList-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Date Enrolled</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $student->fetch_assoc()): ?>
                                <tr>
                                    <td><?=htmlspecialchars($row['userCode']) ?></td>
                                    <td><?=htmlspecialchars($row['fullName']) ?></td>
                                    <td><?=htmlspecialchars($row['email']) ?></td>
                                    <td><?=htmlspecialchars($row['date_enrolled']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../include/script.js"></script>
</body>
</html>