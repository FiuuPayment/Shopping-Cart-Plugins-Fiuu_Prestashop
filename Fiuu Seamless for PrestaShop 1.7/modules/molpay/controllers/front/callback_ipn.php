<?php
/**
* Razer Merchant Services Prestashop Plugin
*
* @package Payment Method
* @author Razer Merchant Services Technical Team <technical-sa@razer.com>
*
*/
class MOLPaycallback_ipnModuleFrontController extends ModuleFrontController {
	public $ssl = true;

	/**
	 * 
	 * 
	 * @see FrontController::postProcess()
	 */
	public function postProcess() {
		$nbcb		= $_POST['nbcb'];
		$amount		= $_POST['amount'];       
		$cartid		= $_POST['orderid'];
		$tranID		= $_POST['tranID'];
		$status		= $_POST['status'];
		$domain		= $_POST['domain']; 
		$currency	= $_POST['currency'];
		$appcode	= $_POST['appcode'];
		$paydate	= $_POST['paydate'];
		$skey		= $_POST['skey'];
		$response	= array();
		foreach( $_POST As $k => $v )
			$response[] = "[".$k."]=".$v;
		$vkey		= Configuration::get('MOLPAY_MERCHANT_VKEY');
		$secretkey	= Configuration::get('MOLPAY_MERCHANT_SKEY');

		$key0 = md5($tranID.$cartid.$status.$domain.$amount.$currency);
		$key1 = md5($paydate.$domain.$key0.$appcode.$secretkey);
		
		if ($skey != $key1)
			$status = -1;

		if($status == "00") {		
			$PS_STATUS = Configuration::get('PS_OS_PAYMENT');
		}
		elseif($status == "22") {
			$PS_STATUS = Configuration::get('PS_OS_PREPARATION');
		} else {
			$PS_STATUS = Configuration::get('PS_OS_ERROR');
		}
		
		$objOrder = new Order( (int)Order::getOrderByCartId($cartid) );
		if (Order::getOrderByCartId($cartid) === false )
		{
			$cart = new Cart($cartid);
			if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active)
				exit;
			
			// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
			$authorized = false;
			if (Module::isEnabled("molpay"))
			{
				$authorized = true;
			}
			if (!$authorized)
				exit;

			$customer = new Customer($cart->id_customer);
			if (!Validate::isLoadedObject($customer))
				exit;

			$extra_vars['transaction_id'] = $tranID;
			$this->module->validateOrder(
				$cartid, 
				$PS_STATUS, 
				$amount, 
				$this->module->displayName, 
				implode("\n ", $response), 
				$extra_vars, 
				null, 
				false, 
				$customer->secure_key,
				null);
		}
		else
		{
			$current_state = $objOrder->current_state;

			if($current_state != 2)
			{
				$new_history = new OrderHistory();
				$new_history->id_order = (int)$objOrder->id;
				$new_history->changeIdOrderState($PS_STATUS, $objOrder, true);
				$new_history->addWithemail(true);
				
				$payment = $objOrder->getOrderPaymentCollection();
				if (isset($payment[0]))
				{
					$payment[0]->transaction_id = $tranID;
					$payment[0]->save();
				}
				
				$msg = new Message();
				$msg->message = ( (count($response) > 0)  ? implode("\n ", $response) : "Missing POST value" );
				$msg->id_cart = (int)$cartid;
				$msg->id_customer = (int)($objOrder->id_customer);
				$msg->id_order = (int)$objOrder->id;
				$msg->private = 1;
				$msg->add();
			}
		}
		
		if ($nbcb == 1) {
			echo "CBTOKEN:MPSTATOK";
			exit();			
		} else {
			$_POST['treq'] = 1; // Additional parameter for IPN
			foreach ($_POST as $k => $v)
				$postData[]= $k."=".$v;
			$postdata = implode("&",$postData);

			if(Configuration::get('MOLPAY_ENVIRONMENT') == "Sandbox")
				$url = "https://sandbox.merchant.razer.com/MOLPay/API/chkstat/returnipn.php";
			else
				$url = "https://www.onlinepayment.com.my/MOLPay/API/chkstat/returnipn.php";

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_POST , 1 );
			curl_setopt($ch, CURLOPT_POSTFIELDS , $postdata );
			curl_setopt($ch, CURLOPT_URL , $url );
			curl_setopt($ch, CURLOPT_HEADER , 1 );
			curl_setopt($ch, CURLINFO_HEADER_OUT , TRUE );
			curl_setopt($ch, CURLOPT_RETURNTRANSFER , 1 );
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER , FALSE );
			curl_setopt($ch, CURLOPT_SSLVERSION , 6 ); // use only TLSv1.2
			$result = curl_exec( $ch );
			curl_close( $ch );			
		}
	}
}