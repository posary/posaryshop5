<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // تحقق إن الإيميل مش مسجل قبل كده
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("هذا البريد مسجل بالفعل");
    }

    $code = rand(100000,999999);

    $sql = "INSERT INTO users (name,email,phone,password,verify_code) VALUES ('$name','$email','$phone','$password','$code')";
    if (mysqli_query($conn,$sql)) {
        // إرسال بريد (بسيط) - يفضل استخدام SMTP فعلي لاحقًا
        $subject = "كود تفعيل حسابك";
        $message = "كود التفعيل الخاص بك: $code";
        $headers = "From: no-reply@localhost";
        @mail($email, $subject, $message, $headers);

        header("Location: verify.html");
        exit();
    } else {
        die("حدث خطأ أثناء التسجيل");
    }
}
?>
