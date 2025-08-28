<?php
$server = "localhost";
$user = "root";
$pass = "";
$database = "tafe";

try{
    $db = new mysqli($server, $user, $pass, $database);
}catch(Exception $err){
    error_log($err->getMessage());
    exit("Error connecting to Database");
}
?>