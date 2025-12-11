<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    die("يجب تسجيل الدخول أولاً");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION["user_id"];
    $game = mysqli_real_escape_string($conn, $_POST["game"]);
    $item = mysqli_real_escape_string($conn, $_POST["item"]);
    $pid = mysqli_real_escape_string($conn, $_POST["playerid"]);
    $amount = (int)$_POST["amount"];
    $pay = mysqli_real_escape_string($conn, $_POST["payment"]);
    $trans = mysqli_real_escape_string($conn, $_POST["transfer"]);

    $sql = "INSERT INTO orders (user_id,game,item,player_id,amount,payment_number,transfer_number)
            VALUES ('$user_id','$game','$item','$pid','$amount','$pay','$trans')";

    if (mysqli_query($conn,$sql)) {
        echo "تم إرسال الطلب";
    } else {
        echo "حدث خطأ";
    }
}
?>
