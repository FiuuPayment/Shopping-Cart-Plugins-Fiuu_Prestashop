<?php
/*
* 2007-2016 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2016 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

/**
 * @since 1.5.0
 */
class MOLPayPaymentModuleFrontController extends ModuleFrontController {
	public $ssl = true;
	public $display_column_left = false;

	/**
	 * @see FrontController::initContent()
	 */
	public function initContent() {
		parent::initContent();

		header('Content-Type: application/json');
		$cart = $this->context->cart;
		if (!$this->module->checkCurrency($cart)) {
			$molpayparams = array(
				'status'        => false,      // Set False to show an error message.
				'error_code'	  => "500",
				'error_desc'    => "Internal Server Error",
				'failureurl'    => ( ($_SERVER['HTTPS'] == "on") ? "https" : "http" )."://".$_SERVER['HTTP_HOST'].__PS_BASE_URI__."index.php?controller=order"
				);
			echo json_encode( $molpayparams );
			exit;
			$this->context->smarty->assign(array(
				'status'        => $molpayparams['status'],
				'error_code'	=> $molpayparams['error_code'],
				'error_desc'    => $molpayparams['error_desc'],
				'failureurl'    => $molpayparams['failureurl'],
			));
		}

		$customer		= new Customer((int)$cart->id_customer);
		$address		= new Address(intval($cart->id_address_invoice));
		$prod_obj		= $cart->getProducts();
		$country_obj	= new Country(intval($address->id_country));

		$currency_obj	= $this->context->currency;
		$currency_code	= $currency_obj->iso_code;
		
		// Fiuu Parameters
		$molpayparams['status']			= true;
		$molpayparams['mpsmerchantid']	= Configuration::get('MOLPAY_MERCHANT_ID');
		$molpayparams['mpsamount']		= number_format( $this->context->cart->getOrderTotal(true, Cart::BOTH), 2, ".", "");
		$molpayparams['mpsorderid']		= intval($this->context->cart->id);
		$molpayparams['mpsbill_name']	= $customer->firstname." ".$customer->lastname;
		$molpayparams['mpsbill_email']	= $customer->email;
		$molpayparams['mpsbill_mobile']	= ( empty($address->phone) ? $address->phone_mobile : $address->phone );
		$molpayparams['mpsbill_desc']	= "";
		for($i=0; $i<count($prod_obj); $i++) {
			$molpayparams['mpsbill_desc']	.=$prod_obj[$i]['name']." x ".$prod_obj[$i]['cart_quantity'];
			$molpayparams['mpsbill_desc']	.="\n";
		}
		$molpayparams['mpscountry']		= $country_obj->iso_code;
		$molpayparams['mpschannel']		= $_POST['payment_options'];
		$vcode_str = $molpayparams['mpsamount'].$molpayparams['mpsmerchantid'].$molpayparams['mpsorderid'].Configuration::get('MOLPAY_MERCHANT_VKEY');
		if (Configuration::get('MOLPAY_EXTENDED_VCODE'))
			$vcode_str .= $currency_code; // same value as mpscurrency
		$molpayparams['mpsvcode']		= md5($vcode_str);
		$molpayparams['mpscurrency']	= $currency_code;
		$molpayparams['mpslangcode']	= "en";
		$molpayparams['mpsapiversion']	= "";
		$molpayparams['mpsreturnurl']	= ( isset($_SERVER['HTTPS'])  ? "https" : "http" )."://".$_SERVER['HTTP_HOST'].__PS_BASE_URI__."index.php?fc=module&module=molpay&controller=validation";

		echo json_encode( $molpayparams );
		exit;
		
		$this->context->smarty->assign(array(
			'status'		=> $molpayparams['status'],
			'mpsmerchantid'	=> $molpayparams['mpsmerchantid'],
			'mpsamount'		=> $molpayparams['mpsamount'],
			'mpsorderid'	=> $molpayparams['mpsorderid'],
			'mpsbill_name'	=> $molpayparams['mpsbill_name'],
			'mpsbill_email'	=> $molpayparams['mpsbill_email'],
			'mpsbill_mobile'=> $molpayparams['mpsbill_mobile'],
			'mpsbill_desc'	=> $molpayparams['mpsbill_desc'],
			'mpscountry'	=> $molpayparams['mpscountry'],
			'mpschannel'	=> $molpayparams['mpschannel'],
			'mpsvcode'		=> $molpayparams['mpsvcode'],
			'mpscurrency'	=> $molpayparams['mpscurrency'],
			'mpslangcode'	=> $molpayparams['mpslangcode'],
			'mpsapiversion'	=> $molpayparams['mpsapiversion'],
			'mpsreturnurl'	=> $molpayparams['mpsreturnurl'],
		));
		
		$this->setTemplate('payment_execution.tpl');
	}
}
