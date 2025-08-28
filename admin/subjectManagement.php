<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/admin/Subject.php");
require_once("../class/admin/Dashboard.php");

// Redirect if not an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$msg = "";
$subject = new Subject($db);
$dashboard = new Dashboard($db);

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $action = $_POST['action'] ?? '';
    $subjectCode = $_POST['subjectCode'] ?? '';
    $subjectName = $_POST['subjectName'] ?? '';
    $courseName = $_POST['courseName'] ?? '';
    $teacherName = $_POST['teacherName'] ?? '';
    $id = $_POST['id'] ?? null;

    try{
        if($action === "addSubject"){
            $subject->addSubject($subjectCode, $subjectName, $courseName);
            $msg = "Subject added successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Added ", "$subjectName added in $courseName");
        }
        elseif($action === "editSubject"){
            $subject->editSubject($subjectCode, $subjectName, $courseName);
            $msg = "Subject updated successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Edited ", "Subject $subjectCode edited");
        }
        elseif($action === "deleteSubject"){
            $subject->deleteSubject($subjectCode);
            $msg = "Subject deleted successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted ", "Subject code $subjectCode deleted");
        }
        elseif($action === "addAssignTeacher"){
            $subject->assignTeacher($subjectName,$teacherName);
            $msg = "Assign Teacher successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Assigned ", "$teacherName assigned to $subjectName");
        }
        elseif($action === "editAssignTeacher"){
            $subject->editAssignTeacher($id, $subjectName, $teacherName);
            $msg = "Update successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Edited ", "Assign ID $id has been edited");
        }
        elseif($action === "deleteAssignTeacher"){
            $subject->deleteAssignTeacher($id);
            $msg = "Delete Successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted ", "Assign ID $id has been deleted");
        }
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}

$subjects = $subject->getSubjects();
$assign = $subject->getAssignSubject();

$subjectSearch = $_GET['subject'] ?? '';
$assignTeacherSearch = $_GET['assignTeacher'] ?? '';

if(!empty($subjectSearch)){
    $subjects = $subject->searchSubject($subjectSearch);
}else{
    $subjects = $subject->getSubjects();
}

if(!empty($assignTeacherSearch)){
    $assign = $subject->searchAssignTeacher($assignTeacherSearch);
}else{
    $assign = $subject->getAssignSubject();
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
                <h1>Subject Management</h1>
            </header>

            <nav class="tab-navigation">
                    <button class="btn" onclick = "showTab('subject', this)">Subject</button>
                    <button class="btn" onclick = "showTab('assignTeacher',  this)">Assign Subject to Teacher</button>
            </nav>

            <div class="subject-tab tab-content" id="subject">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('addSubject', 'subject')">
                            <span class="material-symbols-outlined">add</span> Add Subject
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editSubject', 'subject')">
                            <span class="material-symbols-outlined">cached</span> Edit Subject
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteSubject', 'subject')">
                            <span class="material-symbols-outlined">delete</span> Delete Subject
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="subject" />
                    <input class ="search" type="search" name="subject" id="subjectSearch" placeholder="Search Subject">
                </form>
                <div class="subject-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Subject Code </th>
                                <th>Subject Name</th>
                                <th>Course Name</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while ($row = $subjects->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['subjectCode']) ?></td>
                                    <td><?= htmlspecialchars($row['subjectName']) ?></td>
                                    <td><?= htmlspecialchars($row['courseName']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="assignTeacher-tab tab-content" id="assignTeacher">
                <form method="GET" class="search-bar">
                    <div class="right-button">
                        <button type="button" class = "user-button" onclick = "openForm('addAssignTeacher', 'assignTeacher')">
                            <span class="material-symbols-outlined">add</span> Assign Teacher
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('editAssignTeacher', 'assignTeacher')">
                            <span class="material-symbols-outlined">cached</span> Edit Assign
                        </button>
                        <button type="button" class = "user-button" onclick = "openForm('deleteAssignTeacher', 'assignTeacher')">
                            <span class="material-symbols-outlined">delete</span> Delete Assign
                        </button>
                    </div>
                    <input type="hidden" name="activeTab" value="assignTeacher" />
                    <input class ="search" type="search" name="assignTeacher" id="assignTeacherSearch" placeholder="Search">
                </form>
                <div class="assignTeacher-table">
                    <table class="table">
                        <thead class="table-head">
                            <tr>
                                <th>Assign ID </th>
                                <th>Subject Name</th>
                                <th>Teacher Name</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            <?php while($row = $assign->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['subjectName']) ?></td>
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
                <form action="../admin/subjectManagement.php" method="post">
                    <input type="hidden" name="action" id="formAction" value="add" />
                    <input type="hidden" name="activeTab" id="activeTab" value="<?= htmlspecialchars($_POST['activeTab'] ?? 'subject') ?>" />
                    
                    <div class="form-group" id="subjectCode">
                        <input type="text" name="subjectCode" id="subjectCode" placeholder = "Subject Code">
                    </div>
                    <div class="form-group" id="id" style="display: none;">
                        <input type="type" name="id" placeholder="Assigned ID" />
                    </div>
                    <div class="form-group" id="subjectName">
                        <input type="text" name="subjectName" id="subjectName" placeholder = "Subject Name">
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