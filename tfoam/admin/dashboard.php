<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include "db.php";

$result = pg_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<h2>Admin Dashboard</h2>
<a href="logout.php">Logout</a>

<table border="1" cellpadding="10">
<tr>
  <th>Name</th>
  <th>Phone</th>
  <th>Order</th>
  <th>Total</th>
  <th>Payment</th>
  <th>Status</th>
</tr>

<?php while ($row = pg_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['customer_name'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['order_details'] ?></td>
  <td>₦<?= $row['total_amount'] ?></td>
  <td><?= $row['payment_status'] ?></td>
  <td><?= $row['status'] ?></td>
</tr>
<?php } ?>
</table>
