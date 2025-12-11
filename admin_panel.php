<?php
require "admin_protect.php";
require "db.php";

$q = mysqli_query($conn,"SELECT o.*, u.email, u.name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة الأدمن - الطلبات</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1 style="text-align:center;">جميع الطلبات</h1>
<a href="admin_logout.php" style="color:red;display:block;text-align:center;margin-bottom:10px;">تسجيل خروج</a>

<table style="width:95%;margin:0 auto;border-collapse:collapse;">
<tr>
<th>ID</th><th>العميل</th><th>اللعبة</th><th>الباقة</th><th>Player ID</th><th>Amount</th><th>Payment</th><th>Transfer</th><th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($q)) { ?>
<tr>
<td><?= htmlspecialchars($row['id']) ?></td>
<td><?= htmlspecialchars($row['name'] . " / " . $row['email']) ?></td>
<td><?= htmlspecialchars($row['game']) ?></td>
<td><?= htmlspecialchars($row['item']) ?></td>
<td><?= htmlspecialchars($row['player_id']) ?></td>
<td><?= htmlspecialchars($row['amount']) ?></td>
<td><?= htmlspecialchars($row['payment_number']) ?></td>
<td><?= htmlspecialchars($row['transfer_number']) ?></td>
<td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
