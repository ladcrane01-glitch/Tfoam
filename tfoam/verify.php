<?php
include "db.php";

$reference = $_GET['reference'];
$secret_key = "sk_test_YOUR_SECRET_KEY";

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://api.paystack.co/transaction/verify/$reference",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer $secret_key",
    "Cache-Control: no-cache",
  ],
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if ($result['data']['status'] === 'success') {
  pg_query_params($conn,
    "UPDATE orders SET payment_status='Paid' WHERE reference=$1",
    [$reference]
  );

  echo "✅ Payment successful. Your order is confirmed!";
} else {
  echo "❌ Payment verification failed.";
}
?>
