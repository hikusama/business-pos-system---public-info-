<?php
include __DIR__ . '/../connection/dbh.php';
include __DIR__ . '/../Model/classModel.php';
include __DIR__ . '/../Controller/Logincontroller.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit'])) {
        // Retrieve form data
        $username = htmlspecialchars(strip_tags($_POST['username']));
        $password = htmlspecialchars(strip_tags($_POST['password']));

        if (empty($username) || empty($password)) {
            header("Location: ../index.php?error=Empty Inputs.");
        }


        $login = new Logincontroller($username, $password);
        $role = $login->loginUser(); 

        if ($role === "Admin") {
            header("Location: ../pannel/overview.php", true, 302);
        }else if ($role === "Employee"){
            header("Location: ../pannel/cashier.php", true, 302);
        }else{
            header("Location: ../pannel/404.php", true, 302);
        }
        exit();
    } else {
        header("Location: ../index.php");
        exit();
    }

}
