<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $code = rand(100000,999999);

    $q = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($q) == 0) {
        die("البريد غير موجود");
    }

    mysqli_query($conn, "UPDATE users SET verify_code='$code' WHERE email='$email'");
    @mail($email, "إعادة كلمة السر", "الكود: $code", "From: no-reply@localhost");

    header("Location: reset.html");
    exit();
}
?>
