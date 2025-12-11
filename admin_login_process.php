<?php
session_start();
// عدّل اليوزر والباس دول لأي قيم تحب
$admin_user = "bosary";
$admin_pass = "elposary....78";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST["username"];
    $p = $_POST["password"];

    if ($u === $admin_user && $p === $admin_pass) {
        $_SESSION["admin"] = true;
        header("Location: admin_panel.php");
        exit();
    } else {
        die("بيانات الأدمن خاطئة");
    }
}
?>
