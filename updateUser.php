<?php
$userID = (int) ($_GET['id'] ?? 0);
try {
    //code...
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $dbConnection = require 'dbConnection.php';
    $updateStm = "update `task4` set `fname`= ?,`lname`=?,`address`=?,`gender`=?,`email`=?,`password`=? where `ID`=?";
    $prepareStm = $db->prepare($updateStm);
    $res = $prepareStm->execute([$fname, $lname, $address, $gender, $email, password_hash($password, PASSWORD_DEFAULT), $userID]);
    header("Location: allusers.php");
} catch (Exception $e) {

    echo $e->getMessage();
}
