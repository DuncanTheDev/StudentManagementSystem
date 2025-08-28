<?php
require_once("../include/auth.php");
require_once("../include/connectDB.php");
require_once("../class/admin/User.php");
require_once("../class/admin/Dashboard.php");

// Redirect if not an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$msg = "";
$user = new User($db);
$dashboard = new Dashboard($db);

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $action = $_POST['action'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $retype = $_POST['retypepassword'] ?? '';
    $newPassword = $_POST['newpassword'] ?? '';
    $newRetype = $_POST['newretypepassword'] ?? '';
    if (!empty($_POST['studentID'])) {
        $role = 'student';
        $userCode = $_POST['studentID'];
    } elseif (!empty($_POST['teacherID'])) {
        $role = 'teacher';
        $userCode = $_POST['teacherID'];
    } elseif (!empty($_POST['adminID'])) {
        $role = 'admin';
        $userCode = $_POST['adminID'];
    } else {
        throw new Exception("Please Select Role");
    }

    try{
        if($action === "add"){
            $user->createUser($userCode, $name, $email, $password, $retype, $role);
            $msg ="User created successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Added user", "$role '$name' created");
        }elseif($action === "edit"){
            $user->editUser($userCode, $newPassword, $newRetype);
            $msg ="Password reset";
            $dashboard->activityLog($_SESSION['user_id'], "Reset password", "$role '$userCode' password reset");
        }elseif($action === "delete"){
            $user->deleteUser($userCode);
            $msg ="Delete user successfully";
            $dashboard->activityLog($_SESSION['user_id'], "Deleted user",  "$role '$userCode' deleted");
        }
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}

// Fetch users for display
$students = $user->getUsersByRole('student');
$teachers = $user->getUsersByRole('teacher');
$admins = $user->getUsersByRole('admin');

// Fetch users for display or search
$studentSearch = $_GET['studentSearch'] ?? '';
$teacherSearch = $_GET['teacherSearch'] ?? '';
$adminSearch = $_GET['adminSearch'] ?? '';

if (!empty($studentSearch)) {
    $students = $user->searchUsersByRole('student', $studentSearch);
} else {
    $students = $user->getUsersByRole('student');
}

if (!empty($teacherSearch)) {
    $teachers = $user->searchUsersByRole('teacher', $teacherSearch);
} else {
    $teachers = $user->getUsersByRole('teacher');
}

if (!empty($adminSearch)) {
    $admins = $user->searchUsersByRole('admin', $adminSearch);
} else {
    $admins = $user->getUsersByRole('admin');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Management</title>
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
            <h1>Account Management</h1>
        </header>

        <nav class="tab-navigation">
                <button class="btn" onclick = "showTab('student', this)">Student</button>
                <button class="btn" onclick = "showTab('teacher',  this)">Teacher</button>
                <button class="btn" onclick = "showTab('admin',  this)">Admin</button>
        </nav>

        <div class="student-tab tab-content" id="student">
            <form method="GET" class="search-bar">
                <div class="right-button">
                    <button type="button" class = "user-button" onclick = "openForm('add', 'student')">
                        <span class="material-symbols-outlined">add</span> Add User
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('edit', 'student')">
                        <span class="material-symbols-outlined">cached</span> Reset Password
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('delete', 'student')">
                        <span class="material-symbols-outlined">delete</span> Delete User
                    </button>
                </div>
                <input type="hidden" name="activeTab" value="student" />
                <input class ="search" type="search" name="student" id="studentSearch" placeholder="Search Student">
            </form>
            <div class="student-table">
                <table class="table">
                    <thead class="table-head">
                        <tr>
                            <th>StudentID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        <?php while ($row = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['userCode']) ?></td>
                                <td><?= htmlspecialchars($row['fullName']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="teacher-tab tab-content" id="teacher">
            <form method="GET" class="search-bar">
                <div class="right-button">
                    <button type="button" class = "user-button" onclick = "openForm('add', 'teacher')">
                        <span class="material-symbols-outlined">add</span> Add User
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('edit', 'teacher')">
                        <span class="material-symbols-outlined">cached</span> Reset Password
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('delete', 'teacher')">
                        <span class="material-symbols-outlined">delete</span> Delete User
                    </button>
                </div>
                <input type="hidden" name="activeTab" value="teacher" />
                <input class ="search" type="search" name="teacher" id="teacherSearch" placeholder="Search Teacher">
            </form>
            <div class="teacher-table">
                <table class="table">
                    <thead class="table-head">
                        <tr>
                            <th>TeacherID</th>
                            <th>Teacher Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        <?php while ($row = $teachers->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['userCode']) ?></td>
                                <td><?= htmlspecialchars($row['fullName']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-tab tab-content" id="admin">
            <form method="GET" class="search-bar">
                <div class="right-button">
                    <button type="button" class = "user-button" onclick = "openForm('add', 'admin')">
                        <span class="material-symbols-outlined">add</span> Add User
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('edit', 'admin')">
                        <span class="material-symbols-outlined">cached</span> Reset Password
                    </button>
                    <button type="button" class = "user-button" onclick = "openForm('delete', 'admin')">
                        <span class="material-symbols-outlined">delete</span> Delete User
                    </button>
                </div>
                <input type="hidden" name="activeTab" value="admin" />
                <input class ="search" type="search" name="admin" id="adminSearch" placeholder="Search Admin">
            </form>
            <div class="admin-table">
                <table class="table">
                    <thead class="table-head">
                        <tr>
                            <th>AdminID</th>
                            <th>Admin Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        <?php while ($row = $admins->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['userCode']) ?></td>
                                <td><?= htmlspecialchars($row['fullName']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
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
            <form action="../admin/accountManagement.php" method="post">
                <input type="hidden" name="action" id="formAction" value="add" />
                <input type="hidden" name="activeTab" id="activeTab" value="<?= htmlspecialchars($_POST['activeTab'] ?? 'student') ?>" />

                <div class="form-group" id="studentID">
                    <input type="text" name="studentID" id="studentID" placeholder = "StudentID">
                </div>
                <div class="form-group" id="teacherID">
                    <input type="text" name="teacherID" id="teacherID" placeholder = "TeacherID">
                </div>
                <div class="form-group" id="adminID">
                    <input type="text" name="adminID" id="adminID" placeholder = "AdminID">
                </div>
                <div class="form-group" id="fullName">
                    <input type="text" name="name" placeholder="Full Name"  />
                </div>
                <div class="form-group" id="email">
                    <input type="email" name="email" placeholder="Email"  />
                </div>
                <div class="form-group" id="password">
                    <input type="password" name="password" placeholder="Password"  />
                </div>
                <div class="form-group" id="retype">
                    <input type="password" name="retypepassword" placeholder="Retype Password"  />
                </div>
                <div class="form-group" id="newpassword">
                    <input type="password" name="newpassword" placeholder="New Password"  />
                </div>
                <div class="form-group" id="newretype">
                    <input type="password" name="newretypepassword" placeholder="Retype New Password"  />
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