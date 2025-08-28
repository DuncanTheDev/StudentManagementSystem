<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/teacher/Grade.php");
require_once("../class/teacher/Dashboard.php");

// Redirect if not an teacher
if ($_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$grades = new Grade($db);
$teacherID = $_SESSION['user_id'];
$dashboard = new TeacherDashboard($db);
$msg = "";


if($_SERVER['REQUEST_METHOD'] === "POST"){
    $action = $_POST['action'] ?? '';
    $studentName = $_POST['studentName'] ?? '';
    $subjectName = $_POST['subjectName'] ?? '';
    $grade = $_POST['grade'] ?? '';

    try{
        if($action ==="enterGrade"){
            $grades->enterGrade($studentName, $subjectName, $grade);
            $msg = "Enter grade successful";
            $dashboard->activityLog($teacherID, "Graded ", "$studentName received a $grade in $subjectName");
        }
        elseif($action === "editGrade"){
            $grades->editGrade($studentName, $subjectName, $grade);
            $msg = "Edit grade successful";
            $dashboard->activityLog($teacherID, "Edit Grade ", "$studentName 's $subjectName grade is now $grade");
        }
        elseif($action === "deleteGrade"){
            $grades->deleteGrade($studentName, $subjectName);
            $msg = "Delete grade successful";
            $dashboard->activityLog($teacherID, "Delete Grade", "$studentName 's $subjectName grade has been removed");
        }
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}

$students = $grades->getStudents($teacherID);
$gradeSearch = $_GET['gradeSearch'] ?? '';

if(!empty($gradeSearch)){
    $students = $grades->searchStudent($teacherID, $gradeSearch);
}else{
    $students = $grades->getStudents($teacherID);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../assets/style/styles.css">
    <title>Grade</title>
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
                <h1>Grades</h1>
            </header>

            <div class="enter-grade">
                <form class="search-bar" method="get">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('enterGrade', 'grades')">
                            <span class="material-symbols-outlined">add</span> Enter Grade
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editGrade', 'grades')">
                            <span class="material-symbols-outlined">cached</span> Edit
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteGrade', 'grades')">
                            <span class="material-symbols-outlined">delete</span> Delete
                        </button>
                    </div>
                    <input class ="search" type="search" name="grade" id="gradeSearch" placeholder="Search">
                </form>
                <div class="grade-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?=htmlspecialchars($row['studentName']) ?></td>
                                    <td><?=htmlspecialchars($row['subjectName']) ?></td>
                                    <td><?=htmlspecialchars($row['grade']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <div id="popupForm" class="form-popup hidden">
            <div  class="form-container">
                <span class="close-btn" onclick="closeForm()">&times;</span>
                <h2 id="formTitle">Form</h2>
                <form action="../teacher/grade.php" method="post">
                    <input type="hidden" name="action" id="formAction" value="add" />
                    <input type="hidden" name="activeTab" id="activeTab" value="<?= htmlspecialchars($_POST['activeTab'] ?? 'grades') ?>" />

                    <div class="form-group" id="studentName">
                        <input type="text" name="studentName" id="studentName" placeholder = "Student Name">
                    </div>
                    <div class="form-group" id="subjectName">
                        <input type="text" name="subjectName" id="subjectName" placeholder = "Subject Name">
                    </div>
                    <div class="form-group" id="grade">
                        <input type="text" name="grade" id="grade" placeholder = "Pass or Fail">
                    </div>
                    <div class="form-group" id="role">
                        <input type="hidden" name="role" id="formRole" value=""/>
                    </div>
                    <div class="message">
                        <small class="msg" id="formMsg"><?php echo htmlspecialchars($msg) ?></small>
                    </div>
                    <div class="form-button">
                        <button type="submit" class="btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../include/script.js"></script>
</body>
</html>