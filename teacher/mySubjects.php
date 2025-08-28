<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/teacher/Subjects.php");

// Redirect if not an teacher
if ($_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$mySubjects = new Subjects($db);

$subjects = $mySubjects->getMySubjects();
$subjectSearch = $_GET['mySubject'] ?? '';

if(!empty($subjectSearch)){
    $subjects = $mySubjects->searchSubject($subjectSearch);
}else{
    $subjects = $mySubjects->getMySubjects();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../assets/style/styles.css">
    <title>My Subjects</title>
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
                    <input class ="search" type="search" name="mySubject" id="mySubjectSearch" placeholder="Search">
                </form>
                <div class="mySubject-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Course</th>
                                <th>Students Enrolled</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $subjects->fetch_assoc()): ?>
                                <tr>
                                    <td><?=htmlspecialchars($row['subjectCode']) ?></td>
                                    <td><?=htmlspecialchars($row['subjectName']) ?></td>
                                    <td><?=htmlspecialchars($row['courseName']) ?></td>
                                    <td><?=htmlspecialchars($row['totalStudent']) ?></td>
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