<?php 
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/admin/Course.php");
require_once("../class/admin/Dashboard.php");

// Redirect if not an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$msg = "";
$course = new Course($db);
$dashboard = new Dashboard($db);

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $action = $_POST['action'] ?? '';
    $courseCode = $_POST['courseCode'] ?? '';
    $courseName = $_POST['courseName'] ?? '';
    $teacherName = $_POST['teacherName'] ?? '';
    $id = $_POST['id'] ?? null;

    try{
        if($action === "addCourse"){
            $course->createCourse($courseCode, $courseName);
            $msg = "Add course successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Added course", "'$courseName' created");
        }elseif($action === "addAssign"){
            $course->assignCourse($courseName, $teacherName);
            $msg = "Assign course successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Assigned course ", "$teacherName assigned in $courseName");
        }elseif($action === "editCourse"){
            $course->editCourse($courseCode, $courseName);
            $msg = "Course updated successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Edited course ", "$courseCode edited");
        }elseif($action === "editAssign"){
            $course->editAssignCourse($id, $courseName, $teacherName);
            $msg = "Assignment updated successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Edited assign course ", "$id $courseName $teacherName edited");
        }elseif($action === "deleteAssign"){
            $course->deleteAssign($id);
            $msg = "Assignment deleted successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted assigned course ", "ID $id deleted");
        }elseif($action === "deleteCourse"){
            $course->deleteCourse($courseCode);
            $msg = "Course delted successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted course ", "$courseCode deleted");
        }
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}

//fetch courses for display
$courses = $course->getCourses();
$assign = $course->getAssignCourse();

$courseSearch = $_GET['course'] ?? '';
$assignSearch = $_GET['assign'] ?? '';

if(!empty($courseSearch)){
    $courses = $course->searchCourse($courseSearch);
} else {
    $courses = $course->getCourses();
}

if(!empty($assignSearch)){
    $assign = $course->searchAssign($assignSearch);
} else {
    $assign = $course->getAssignCourse();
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
        <main class="main-content">
            <header class="title">
                <h1>Course Management</h1>
            </header>

            <nav class="tab-navigation">
                    <button class="btn" onclick = "showTab('course', this)">Course</button>
                    <button class="btn" onclick = "showTab('assign',  this)">Assign</button>
            </nav>

            <div class="course-tab tab-content" id="course">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('addCourse', 'course')">
                            <span class="material-symbols-outlined">add</span> Add Course
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editCourse', 'course')">
                            <span class="material-symbols-outlined">cached</span> Edit Course
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteCourse', 'course')">
                            <span class="material-symbols-outlined">delete</span> Delete Course
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="course" />
                    <input class ="search" type="search" name="course" id="courseSearch" placeholder="Search Course">
                </form>
                <div class="course-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $courses->fetch_assoc()): ?>
                                <tr>
                                    <td><?=htmlspecialchars($row['courseCode']) ?></td>
                                    <td><?=htmlspecialchars($row['courseName']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="assign-tab tab-content" id="assign">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('addAssign', 'assign')">
                            <span class="material-symbols-outlined">add</span> Assign
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editAssign', 'assign')">
                            <span class="material-symbols-outlined">cached</span> Edit
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteAssign', 'assign')">
                            <span class="material-symbols-outlined">delete</span> Delete
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="assign" />
                    <input class ="search" type="search" name="assign" id="assignSearch" placeholder="Search">
                </form>
                <div class="assign-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Assign ID</th>
                                <th>Course Name</th>
                                <th>Teacher Name</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $assign->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['assignID']) ?></td>
                                    <td><?= htmlspecialchars($row['courseName']) ?></td>
                                    <td><?= htmlspecialchars($row['teacherName']) ?></td>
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
                <form action="../admin/courseManagement.php" method="post">
                    <input type="hidden" name="action" id="formAction" value="add" />
                    <input type="hidden" name="activeTab" id="activeTab" value="<?= htmlspecialchars($_POST['activeTab'] ?? 'course') ?>" />
                    
                    <div class="form-group" id="courseCode">
                        <input type="text" name="courseCode" id="courseCode" placeholder = "Course Code">
                    </div>
                    <div class="form-group" id="id" style="display: none;">
                        <input type="type" name="id" placeholder="Assigned ID" />
                    </div>
                    <div class="form-group" id="courseName">
                        <input type="text" name="courseName" id="courseName" placeholder = "Course Name">
                    </div>
                    <div class="form-group" id="teacherName">
                        <input type="text" name="teacherName" id="teacherName" placeholder = "Teacher Name">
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