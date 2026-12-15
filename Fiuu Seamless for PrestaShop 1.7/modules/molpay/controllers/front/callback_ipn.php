<?php
/**
* Fiuu Prestashop Plugin
*
* @package Payment Method
* @author Fiuu Technical Team <technical@fiuu.com>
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
		$response = $this->module->getPaymentResponse();

		// Invalid skey or another merchant ID: leave the order unchanged
		if (!$this->module->isValidResponse($response)) {
			exit;
		}

		// Not acknowledged, so Fiuu sends the response again
		if (!$this->module->processResponse($response)) {
			exit;
		}

		if ($response['nbcb'] == 1) {
			echo "CBTOKEN:MPSTATOK";
		} else {
			$this->module->sendReturnIpn();
		}

		exit;
	}
}
