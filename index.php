<?php
session_start();
require_once("./include/connectDB.php");
require_once("./class/Account.php");

$msg = "";
$account = new Account($db);

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    try{
        $account->login($email, $password);
    }catch(Exception $e){
        $msg = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/style/styles.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class = "index">
            <form class="login_form" action="index.php" method="POST" onsubmit="return validateForm(event)">
                <div class="logo">
                    <img src="./assets/images/Tafe_logo.png" alt="TAFE Logo">
                </div>
                <div class="input_box">
                    <input type="text" name="email" id="email" placeholder="Enter your Email">
                </div>
                <div class="input_box">
                    <input type="password" name="password" id="password" placeholder="Enter your Password">
                </div>
                <div class="message">
                    <small class="msg" id="formMsg"><?php echo htmlspecialchars($msg) ?></small>
                </div>
                <button type="submit" class="button">Login</button>
            </form>
        </div>
    </div>
</body>
</html>