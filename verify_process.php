<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = mysqli_real_escape_string($conn, $_POST["code"]);

    $res = mysqli_query($conn, "SELECT * FROM users WHERE verify_code='$code' AND verified=0");
    if (mysqli_num_rows($res) == 1) {
        mysqli_query($conn, "UPDATE users SET verified=1 WHERE verify_code='$code'");
        header("Location: index.html");
        exit();
    } else {
        die("الكود غير صحيح أو الحساب مفعل بالفعل");
    }
}
?>
