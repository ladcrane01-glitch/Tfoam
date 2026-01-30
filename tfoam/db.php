<?php
$host = "localhost";
$port = "5432";
$dbname = "mattress_business";
$user = "postgres";
$password = "YOUR_PASSWORD_HERE";

$conn = pg_connect("
  host=$host 
  port=$port 
  dbname=$dbname 
  user=$user 
  password=$password
");

if (!$conn) {
  die("Database connection failed");
}
?>
