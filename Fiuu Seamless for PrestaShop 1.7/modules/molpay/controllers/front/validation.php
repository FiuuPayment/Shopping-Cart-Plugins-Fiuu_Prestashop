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

		$response = $this->module->getPaymentResponse();

		// Invalid skey or another merchant ID: leave the order unchanged
		if (!$this->module->isValidResponse($response)) {
			$this->errors[] = $this->module->l('Invalid payment response. Please contact the store.', 'validation');
			$this->redirectWithNotifications('index.php?controller=order&step=1');
		}

		if ($this->module->processResponse($response)) {
			$this->module->sendReturnIpn();
		}

		// The order may have been created by the callback, so read it from the cart
		$id_order = (int)Order::getOrderByCartId((int)$response['orderid']);

		if (!$id_order) {
			Tools::redirect('index.php?controller=order&step=1');
		}

		$order = new Order($id_order);

		Tools::redirect('index.php?controller=order-confirmation&id_cart='.(int)$order->id_cart.'&id_module='.$this->module->id.'&id_order='.$id_order.'&key='.$order->secure_key);
	}
}
