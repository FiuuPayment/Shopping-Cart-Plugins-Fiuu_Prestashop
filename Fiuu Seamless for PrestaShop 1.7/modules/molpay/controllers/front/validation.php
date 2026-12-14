<?php
/**
* Fiuu Prestashop Plugin
*
* @package Payment Method
* @author Fiuu Technical Team <technical@fiuu.com>
*
*/

class MOLPayValidationModuleFrontController extends ModuleFrontController {
	public $display_column_left = false;
	public $display_column_right = false;
	public $ssl = true;

	/**
	 *
	 *
	 * @see FrontController::postProcess()
	 */
	public function postProcess() {
		// Fiuu returns the customer with a cross-site POST, so the browser does not send the shop cookie (SameSite=Lax).
		// Do not write a new cookie here, or it replaces the customer's session before the order confirmation page.
		if (!isset($_COOKIE[$this->context->cookie->getName()])) {
			$this->context->cookie->disallowWriting();
		}

		$amount = $_POST['amount'];
		$cartid = $_POST['orderid'];

		// Load the cart from the returned order ID, not from the session
		$cart = new Cart((int)$cartid);

		if (!Validate::isLoadedObject($cart) || $cart->id_customer == 0 || !$this->module->active) {
			Tools::redirect('index.php?controller=order&step=1');
		}

		$customer = new Customer($cart->id_customer);

		if (!Validate::isLoadedObject($customer)) {
			Tools::redirect('index.php?controller=order&step=1');
		}

		// The payment module checks below read the cart and customer from the context
		$this->context->cart = $cart;
		$this->context->customer = $customer;

		$tranID = $_POST['tranID'];
		$status = $_POST['status'];
		$domain = $_POST['domain'];
		$currency = $_POST['currency'];
		$appcode = $_POST['appcode'];
		$paydate = $_POST['paydate'];
		$skey = isset($_POST['skey']) ? $_POST['skey'] : '';
		$response = array();

		foreach ($_POST as $k => $v) {
			$response[] = "[".$k."]=".$v;
		}

		$vkey = Configuration::get('MOLPAY_MERCHANT_VKEY');
		$secretkey = Configuration::get('MOLPAY_MERCHANT_SKEY');

		$key0 = md5($tranID.$cartid.$status.$domain.$amount.$currency);
		$key1 = md5($paydate.$domain.$key0.$appcode.$secretkey);

		// Invalid skey or another merchant ID: leave the order unchanged
		if (!hash_equals($key1, (string)$skey) || (string)$domain !== trim(Configuration::get('MOLPAY_MERCHANT_ID'))) {
			$this->errors[] = $this->module->l('Invalid payment response. Please contact the store.', 'validation');
			$this->redirectWithNotifications('index.php?controller=order&step=1');
		}

		if ($status == "00") {
			$PS_STATUS = Configuration::get('PS_OS_PAYMENT');
		} elseif ($status == "22") {
			$PS_STATUS = Configuration::get('PS_OS_PREPARATION');
		} else {
			$PS_STATUS = Configuration::get('PS_OS_ERROR');
		}

		// Paid currency must match the order currency (Fiuu returns MYR as "RM")
		$order_currency = new Currency((int)$cart->id_currency);
		$paid_currency = strtoupper((string)$currency);

		if ($paid_currency == "RM") {
			$paid_currency = "MYR";
		}

		if ($status == "00" && $paid_currency !== strtoupper((string)$order_currency->iso_code)) {
			$PS_STATUS = Configuration::get('PS_OS_ERROR');
		}

		$objOrder = new Order((int)Order::getOrderByCartId($cartid));

		if (Order::getOrderByCartId($cartid) === false) {
			$cart = new Cart($cartid);

			if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active) {
				exit;
			}

			// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
			$authorized = false;

			foreach (Module::getPaymentModules() as $module) {
				if ($module['name'] == 'molpay') {
					$authorized = true;
					break;
				}
			}

			if (!$authorized) {
				exit;
			}

			$customer = new Customer($cart->id_customer);

			if (!Validate::isLoadedObject($customer)) {
				exit;
			}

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
				null
			);
		} else {
			$current_state = $objOrder->current_state;

			// Update only an order that is still unpaid: pending or failed, and never at Payment accepted before
			// PrestaShop moves a new order to a backorder status when a product is out of stock
			$unpaid_states = array(
				(int)Configuration::get('PS_OS_PREPARATION'),
				(int)Configuration::get('PS_OS_ERROR'),
				(int)Configuration::get('PS_OS_OUTOFSTOCK_PAID'),
				(int)Configuration::get('PS_OS_OUTOFSTOCK_UNPAID')
			);

			$paid_history = $objOrder->getHistory(
				(int)$this->context->language->id,
				(int)Configuration::get('PS_OS_PAYMENT')
			);

			$is_unpaid = in_array((int)$current_state, $unpaid_states) && count($paid_history) == 0;

			if ($is_unpaid) {
				// Paid amount must match the order total, as validateOrder() checks for a new order
				$paid_amount = number_format((float)$amount, 2);
				$order_total = number_format((float)$objOrder->getOrdersTotalPaid(), 2);

				if ($status == "00" && $paid_amount !== $order_total) {
					$PS_STATUS = Configuration::get('PS_OS_ERROR');
				}

				$new_history = new OrderHistory();
				$new_history->id_order = (int)$objOrder->id;
				$new_history->changeIdOrderState($PS_STATUS, $objOrder, true);
				$new_history->addWithemail(true);

				$payment = $objOrder->getOrderPaymentCollection();

				if (isset($payment[0])) {
					$payment[0]->transaction_id = $tranID;
					$payment[0]->save();
				}

				$msg = new Message();
				$msg->message = ((count($response) > 0) ? implode("\n ", $response) : "Missing POST value");
				$msg->id_cart = (int)$cartid;
				$msg->id_customer = (int)($objOrder->id_customer);
				$msg->id_order = (int)$objOrder->id;
				$msg->private = 1;
				$msg->add();
			}
		}

		$_POST['treq'] = '1'; // Additional parameter for IPN

		foreach ($_POST as $k => $v) {
			$postData[] = $k."=".$v;
		}

		$postdata = implode("&", $postData);
		$url = $this->module->getReturnIpnUrl();

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);

		$result = curl_exec($ch);
		curl_close($ch);

		Tools::redirect('index.php?controller=order-confirmation&id_cart='.$cartid.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key);
	}
}
