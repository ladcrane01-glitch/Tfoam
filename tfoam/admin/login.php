<?php
session_start();
include "db.php";

if ($_POST) {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  $result = pg_query_params($conn,
    "SELECT * FROM admin_users WHERE username=$1",
    [$user]
  );

  $admin = pg_fetch_assoc($result);

  if ($admin && password_verify($pass, $admin['password'])) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
    exit;
  }

  echo "Invalid login";
}
?>

<form method="POST">
  <h2>Admin Login</h2>
  <input name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button>Login</button>
</form>
