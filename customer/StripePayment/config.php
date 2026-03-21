<?php
	require_once "stripe-php-master/init.php";
	require_once "products.php";

$stripeDetails = array(
		"secretKey" => "sk_test_51SbcJHCGnuofufLy2YH8uk9HWUsrJjUwQG0uiWDmwJIMWQwTadPIIu2rJs7KJudWAGRdneOJLhVdDnlhS4AMI5tC004hd9rlWG",  //Your Stripe Secret key
		"publishableKey" => "pk_test_51SbcJHCGnuofufLyfNVbU7c8SWy6qiGei5Om9bqRTsh62Z1YSkbXQ4Mx7Aks6YzFlZrhlhRRypdFTLhVncvRnBec00DBcg5PD6"  //Your Stripe Publishable key
	);


	\Stripe\Stripe::setApiKey($stripeDetails['secretKey']);

	
?>
