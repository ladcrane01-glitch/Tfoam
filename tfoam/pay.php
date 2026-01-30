<?php
include "db.php";

$order_id = $_GET['order_id'];

$result = pg_query_params($conn,
  "SELECT * FROM orders WHERE id = $1",
  [$order_id]
);

$order = pg_fetch_assoc($result);
$amount = $order['total_amount'] * 100; // Paystack uses kobo
$email = "customer@temitopeoba.com"; // placeholder
$reference = uniqid("ORDER_");

pg_query_params($conn,
  "UPDATE orders SET reference = $1 WHERE id = $2",
  [$reference, $order_id]
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Complete Payment</title>
  <script src="https://js.paystack.co/v1/inline.js"></script>
</head>
<body style="text-align:center; padding-top:50px; font-family:Arial;">

<h2>Complete Payment</h2>
<p>Total: ₦<?php echo $order['total_amount']; ?></p>

<button onclick="payWithPaystack()">Pay Now</button>

<script>
function payWithPaystack(){
  var handler = PaystackPop.setup({
    key: 'pk_test_YOUR_PUBLIC_KEY',
    email: '<?php echo $email; ?>',
    amount: <?php echo $amount; ?>,
    ref: '<?php echo $reference; ?>',
    callback: function(response){
      window.location.href = "verify.php?reference=" + response.reference;
    },
    onClose: function(){
      alert('Payment window closed.');
    }
  });
  handler.openIframe();
}
</script>

</body>
</html>
