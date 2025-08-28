<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/admin/Enrollment.php");
require_once("../class/admin/Dashboard.php");

// Redirect if not an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$msg = "";
$enrollment = new Enrollment($db);
$dashboard = new Dashboard($db);

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $studentName = $_POST['studentName'] ?? '';
    $courseName = $_POST['courseName']?? '';
    $subjectName = $_POST['subjectName'] ?? '';

    try{
        if($action === "enrollCourse"){
            $enrollment->enrollCourse($studentName, $courseName);
            $msg = "Student enrollment successful";
            $dashboard->activityLog($_SESSION['user_id'], "Enrolled ", "$studentName enrolled in $courseName");
        }
        elseif($action === "editEnrollCourse"){
            $enrollment->editEnrollCourse($id, $studentName, $courseName);
            $msg = "Edit enrollment successful";
            $dashboard->activityLog($_SESSION['user_id'], "Editted ", "$studentName changed course $courseName");
        }
        elseif($action === "deleteEnrollCourse"){
            $enrollment->deleteEnrollment($id);
            $msg = "Delete enrollment successful";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted ", "ID $id removed from the course");
        }
        elseif($action === "enrollSubject"){
            $enrollment->enrollSubject($studentName, $subjectName);
            $msg = ("Student enrollment successful");
            $dashboard->activityLog($_SESSION['user_id'], "Enrolled ", "$studentName enrolled in subject $subjectName");
        }
        elseif($action === "editEnrollSubject"){
            $enrollment->editEnrollSubject($id, $studentName, $subjectName);
            $msg = "Edit enrollment successful";
            $dashboard->activityLog($_SESSION['user_id'], "Editted ", "$studentName edit subject $subjectName");
        }
        elseif($action === "deleteEnrollSubject"){
            $enrollment->deleteEnrollSubject($id);
            $msg = "Delete enrollment successful";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted ", "ID $id removed from the subject");
        }
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}

$studentEnroll = $enrollment->getEnrollments();
$subjectEnroll = $enrollment->getEnrollSubjects();

$enrollCourse = $_GET['enrollCourse'] ?? '';
$enrollSubject = $_GET['enrollSubject'] ?? '';

if(!empty($enrollCourse)){
    $studentEnroll = $enrollment->searchEnrollCourse($enrollCourse);
}else{
    $studentEnroll = $enrollment->getEnrollments();
}
if(!empty($enrollSubject)){
    $subjectEnroll = $enrollment->searchEnrollSubject($enrollSubject);
}else{
    $subjectEnroll = $enrollment->getEnrollSubjects();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Management</title>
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
        <main class="main-content">
            <header class="title">
                <h1>Enrollment Management</h1>
            </header>

            <nav class="tab-navigation">
                    <button class="btn" onclick = "showTab('enrollCourse', this)">Enroll Course</button>
                    <button class="btn" onclick = "showTab('enrollSubject',  this)">Enroll Subject</button>
            </nav>

            <div class="enrollCourse-tab tab-content" id="enrollCourse">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('enrollCourse', 'enrollCourse')">
                            <span class="material-symbols-outlined">add</span> Enroll Student
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editEnrollCourse', 'enrollCourse')">
                            <span class="material-symbols-outlined">cached</span> Edit
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteEnrollCourse', 'enrollCourse')">
                            <span class="material-symbols-outlined">delete</span> Delete
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="enrollCourse" />
                    <input class ="search" type="search" name="enrollCourse" id="enrollCourseSearch" placeholder="Search">
                </form>
                <div class="enrollCourse-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>ID</th>
                                <th>Student Name </th>
                                <th>Course Name</th>
                                <th>Enrollment Date</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while ($row = $studentEnroll->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['studentName']) ?></td>
                                    <td><?= htmlspecialchars($row['courseName']) ?></td>
                                    <td><?= htmlspecialchars($row['dateEnrolled']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="enrollSubject-tab tab-content" id="enrollSubject">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('enrollSubject', 'enrollSubject')">
                            <span class="material-symbols-outlined">add</span> Enroll Subject
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editEnrollSubject', 'enrollSubject')">
                            <span class="material-symbols-outlined">cached</span> Edit
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteEnrollSubject', 'enrollSubject')">
                            <span class="material-symbols-outlined">delete</span> Delete
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="enrollSubject" />
                    <input class ="search" type="search" name="enrollSubject" id="enrollSubjectSearch" placeholder="Search">
                </form>
                <div class="enrollSubject-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Subject Name</th>
                                <th>Subject Code</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while ($row = $subjectEnroll->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['studentName']) ?></td>
                                    <td><?= htmlspecialchars($row['subjectName']) ?></td>
                                    <td><?= htmlspecialchars($row['subjectCode']) ?></td>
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
                <form action="../admin/enrollmentManagement.php" method="post">
                    <input type="hidden" name="action" id="formAction" value="add" />
                    <input type="hidden" name="activeTab" id="activeTab" value="<?= htmlspecialchars($_POST['activeTab'] ?? 'enrollCourse') ?>" />
                    <div class="form-group" id="id" style="display: none;">
                        <input type="type" name="id" placeholder="Enter ID" />
                    </div>
                    <div class="form-group" id="studentName">
                        <input type="text" name="studentName" id="studentName" placeholder = "Student Name">
                    </div>
                    <div class="form-group" id="subjectName">
                        <input type="text" name="subjectName" id="subjectName" placeholder = "Subject Name">
                    </div>
                    <div class="form-group" id="courseName">
                        <input type="text" name="courseName" id="courseName" placeholder = "Course Name">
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