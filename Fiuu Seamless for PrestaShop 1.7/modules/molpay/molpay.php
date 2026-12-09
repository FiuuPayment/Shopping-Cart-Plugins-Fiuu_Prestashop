<?php
/**
* Fiuu Prestashop Plugin
*
* @package Payment Method
* @author Fiuu Technical Team <technical@fiuu.com>
*
*/
use PrestaShop\PrestaShop\Core\Payment\PaymentOption;

if (!defined('_PS_VERSION_'))
    exit;

class MOLPay extends PaymentModule {
	private $_html = '';
	private $_postErrors = array();
	private $molpay_channels = array(
			'credit' 		=> array( 'name' => "Credit Card/ Debit Card", 'logo' => "views/img/credit.png", 'currency' => array("MYR") ),
			'maybank2u' 	=> array( 'name' => "Maybank(Maybank2u)", 'logo' => "views/img/maybank2u.png", 'currency' => array("MYR") ),
			'cimbclicks' 	=> array( 'name' => "CIMB Bank(CIMB Clicks)", 'logo' => "views/img/cimb.png", 'currency' => array("MYR") ),
			'affinonline' 	=> array( 'name' => "Affin Bank(Affin Online)", 'logo' => "views/img/affin-epg.png", 'currency' => array("MYR") ),
			'amb' 			=> array( 'name' => "Am Bank (Am Online)", 'logo' => "views/img/amb.png", 'currency' => array("MYR") ),
			'hlb' 			=> array( 'name' => "Hong Leong Bank(HLB Connect)", 'logo' => "views/img/hlb.png", 'currency' => array("MYR") ),
			'pbb' 			=> array( 'name' => "PublicBank (PBB Online)", 'logo' => "views/img/publicbank.png", 'currency' => array("MYR") ),
			'rhb' 			=> array( 'name' => "RHB Bank(RHB Now)", 'logo' => "views/img/rhb.png", 'currency' => array("MYR") ),
			'fpx_mb2u'		=> array( 'name' => "FPX Maybank(Maybank2u)", 'logo' => "views/img/fpx_mb2u.png", 'currency' => array("MYR") ),
			'fpx_cimbclicks'=> array( 'name' => "FPX CIMB Bank(CIMB Clicks)", 'logo' => "views/img/fpx_cimbclicks.png", 'currency' => array("MYR") ),
			'fpx_abb'		=> array( 'name' => "FPX Affin Bank Berhad", 'logo' => "views/img/fpx_abb.png", 'currency' => array("MYR") ),
			'fpx_abmb'		=> array( 'name' => "FPX Alliance Bank (Alliance Online)", 'logo' => "views/img/fpx_abmb.png", 'currency' => array("MYR") ),
			'fpx_amb'		=> array( 'name' => "FPX Am Bank (Am Online)", 'logo' => "views/img/fpx_amb.png", 'currency' => array("MYR") ),
			'fpx_bimb'		=> array( 'name' => "FPX Bank Islam", 'logo' => "views/img/fpx_bimb.png", 'currency' => array("MYR") ),
			'fpx_bkrm'		=> array( 'name' => "FPX Bank Kerjasama Rakyat Malaysia", 'logo' => "views/img/fpx_bkrm.png", 'currency' => array("MYR") ),
			'fpx_bmmb'		=> array( 'name' => "FPX Bank Muamalat", 'logo' => "views/img/fpx_bmmb.png", 'currency' => array("MYR") ),
			'fpx_bsn'		=> array( 'name' => "FPX Bank Simpanan Nasional (myBSN)", 'logo' => "views/img/fpx_bsn.png", 'currency' => array("MYR") ),
			'fpx_hlb'		=> array( 'name' => "FPX Hong Leong Bank(HLB Connect)", 'logo' => "views/img/fpx_hlb.png", 'currency' => array("MYR") ),
			'fpx_hsbc'		=> array( 'name' => "FPX Hongkong and Shanghai Banking Corporation", 'logo' => "views/img/fpx_hsbc.png", 'currency' => array("MYR") ),
			'fpx_kfh'		=> array( 'name' => "FPX Kuwait Finance House", 'logo' => "views/img/fpx_kfh.png", 'currency' => array("MYR") ),
			'fpx_ocbc'		=> array( 'name' => "FPX OCBC Bank", 'logo' => "views/img/fpx_ocbc.png", 'currency' => array("MYR") ),
			'fpx_pbb'		=> array( 'name' => "FPX PublicBank (PBB Online)", 'logo' => "views/img/fpx_pbb.png", 'currency' => array("MYR") ),
			'fpx_rhb'		=> array( 'name' => "FPX RHB Bank(RHB Now)", 'logo' => "views/img/fpx_rhb.png", 'currency' => array("MYR") ),
			'fpx_scb'		=> array( 'name' => "FPX Standard Chartered Bank", 'logo' => "views/img/fpx_scb.png", 'currency' => array("MYR") ),
			'fpx_uob'		=> array( 'name' => "FPX United Overseas Bank (UOB)", 'logo' => "views/img/fpx_uob.png", 'currency' => array("MYR") ),
			'cash-711' 		=> array( 'name' => "7-Eleven (Fiuu Cash)", 'logo' => "views/img/cash.png", 'currency' => array("MYR") ),
			'ATMVA' 		=> array( 'name' => "ATM Transfer via Permata Bank", 'logo' => "views/img/Cash-PermataBank.png", 'currency' => array("IDR") ),
			'dragonpay' 	=> array( 'name' => "Dragonpay", 'logo' => "views/img/dragonpay.png", 'currency' => array("PHP") ),
			'paysbuy' 		=> array( 'name' => "PaysBuy", 'logo' => "views/img/paysbuy.png", 'currency' => array("THB","AUD","GBP","EUR","HKD","JPY","NZD","SGD","CHF","USD") ),
			'Point-BCard' 	=> array( 'name' => "Bcard points", 'logo' => "views/img/pointbcard.png", 'currency' => array("MYR") ),
			'NGANLUONG' 	=> array( 'name' => "NGANLUONG", 'logo' => "views/img/nganluong.png", 'currency' => array("VND","USD") ),
			'enetsD' 		=> array( 'name' => "eNETS", 'logo' => "views/img/enetsD.png", 'currency' => array("SGD") ),
			'UPOP'	 		=> array( 'name' => "China Union pay", 'logo' => "views/img/Unionpay.png", 'currency' => array("MYR","USD","CNY") ),
			'alipay' 		=> array( 'name' => "Alipay", 'logo' => "views/img/alipay.png", 'currency' => array("MYR","USD","CNY") ),
			'paypal'        => array( 'name' => "PayPal", 'logo' => "views/img/paypal.png", 'currency' => array("USD","AUD","GBP","CAD","CZK","DKK","EUR","HKD","HUF","ILS","JPY","MYR","MXN","NZD","NOK","PHP","PLN","SGD","SEK","CHF","TWD","THB") ),
			'cash-epay' 	=> array( 'name' => "e-Pay", 'logo' => "views/img/epay.png", 'currency' => array("MYR") ),
			'PEXPLUS' 		=> array( 'name' => "PEx+", 'logo' => "views/img/pexplus.png", 'currency' => array("MYR") ),
			'jompay' 		=> array( 'name' => "JOMPay", 'logo' => "views/img/jompay.png", 'currency' => array("MYR") ),
			'Cash-Esapay' 	=> array( 'name' => "Cash Esapay", 'logo' => "views/img/esapay.png", 'currency' => array("MYR") ),
			'BOOST' 		=> array( 'name' => "Boost", 'logo' => "views/img/boost.png", 'currency' => array("MYR") ),
			'MB2U_QRPay-Push' 	=> array( 'name' => "Maybank QRPay", 'logo' => "views/img/maybankQR.png", 'currency' => array("MYR") ),
			'RazerPay' 		=> array( 'name' => "Razer Pay", 'logo' => "views/img/razerpay.png", 'currency' => array("MYR") ),
			'TNG-EWALLET' 	=> array( 'name' => "Touch `n Go eWallet", 'logo' => "views/img/touchngo_ewallet.png", 'currency' => array("MYR") ),
			'WeChatPayMY' 	=> array( 'name' => "WeChatPayMY", 'logo' => "views/img/wechatpay_my.png", 'currency' => array("MYR") ),
			'GrabPay' 	=> array( 'name' => "Grab Pay", 'logo' => "views/img/grabpay.png", 'currency' => array("MYR") ),
			'Atome' 	=> array( 'name' => "Atome", 'logo' => "views/img/atome.png", 'currency' => array("MYR","SGD","THB","PHP") )
		);

	// Admin layout only: groups the channel checkboxes. Channels not listed here appear under "Others".
	private $molpay_channel_groups = array(
			'Credit / Debit Card'		=> array('credit', 'UPOP'),
			'Online Banking (FPX)'		=> array('fpx_mb2u', 'fpx_cimbclicks', 'fpx_abb', 'fpx_abmb', 'fpx_amb', 'fpx_bimb', 'fpx_bkrm', 'fpx_bmmb', 'fpx_bsn', 'fpx_hlb', 'fpx_hsbc', 'fpx_kfh', 'fpx_ocbc', 'fpx_pbb', 'fpx_rhb', 'fpx_scb', 'fpx_uob'),
			'Online Banking (Direct)'	=> array('maybank2u', 'cimbclicks', 'affinonline', 'amb', 'hlb', 'pbb', 'rhb', 'jompay'),
			'E-Wallet / QR'				=> array('BOOST', 'MB2U_QRPay-Push', 'TNG-EWALLET', 'GrabPay', 'WeChatPayMY', 'alipay', 'paypal', 'RazerPay'),
			'Cash / Over the Counter'	=> array('cash-711', 'cash-epay', 'Cash-Esapay'),
			'Buy Now Pay Later'			=> array('Atome'),
			'Other Countries'			=> array('ATMVA', 'dragonpay', 'paysbuy', 'NGANLUONG', 'enetsD'),
		);

	public function __construct() {
		$this->name = 'molpay';
		$this->tab = 'payments_gateways';
		$this->version = '3.0.0';
		$this->author = 'Fiuu';
		$this->author_uri = 'https://github.com/FiuuPayment/Shopping-Cart-Plugins-Fiuu_Prestashop';
		$this->controllers = array('payment', 'validation');
		$this->bout_valide = $this->l('Validate');        
		$this->currencies = true;
		$this->currencies_mode = 'checkbox';        
		$this->bootstrap = true;

		$config = Configuration::getMultiple(array('MOLPAY_MERCHANT_VKEY', 'MOLPAY_MERCHANT_SKEY', 'MOLPAY_MERCHANT_ID', 'MOLPAY_ENVIRONMENT'));
		if(isset($config['MOLPAY_MERCHANT_VKEY']))
			$this->MOLPAY_MERCHANT_VKEY = $config['MOLPAY_MERCHANT_VKEY'];
		if(isset($config['MOLPAY_MERCHANT_SKEY']))
            $this->MOLPAY_MERCHANT_SKEY = $config['MOLPAY_MERCHANT_SKEY'];
		if(isset($config['MOLPAY_MERCHANT_ID']))
			$this->MOLPAY_MERCHANT_ID = $config['MOLPAY_MERCHANT_ID'];
		if(isset($config['MOLPAY_ENVIRONMENT']))
            $this->MOLPAY_ENVIRONMENT = $config['MOLPAY_ENVIRONMENT'];

		parent::__construct();
		$this->displayName = 'Fiuu - Leading Payment Gateway in South East Asia';
		$this->description = $this->l('The leading payment gateway in South East Asia Grow your business with Fiuu payment solutions & free features: Physical Payment at 7-Eleven, Seamless Checkout, Tokenization, Loyalty Program and more.');
		$this->confirmUninstall = $this->l('Are you sure you want to delete your details ?');

		if(!count(Currency::checkPaymentCurrencies($this->id)))
				$this->warning = $this->l('No currency set for this module');
		if(!isset($this->MOLPAY_MERCHANT_VKEY) || !isset($this->MOLPAY_MERCHANT_SKEY) || !isset($this->MOLPAY_MERCHANT_ID))
				$this->warning = $this->l('Your Fiuu account must be set correctly');
		if(!isset($this->MOLPAY_ENVIRONMENT))
				$this->warning = $this->l('This plugin required an environment type selected.');
	}

	/**
	 * Install the Fiuu module into prestashop
	 * 
	 * @return boolean
	 */
	public function install() {
		if (!parent::install() || !$this->registerHook('paymentOptions') || !$this->registerHook('paymentReturn') || !$this->registerHook('payment') || !$this->registerHook('header') )
			return false;
		else
			return true;
	}

	/**
	 * Uninstall the Fiuu module from prestashop
	 * 
	 * @return boolean
	 */
	public function uninstall() {
		foreach( $this->molpay_channels As $k => $v ) {
			if( Configuration::get($k."_on") ) {
				if( !Configuration::deleteByName($k."_on") )
					return false;
			}
		}
		if (!Configuration::deleteByName('MOLPAY_MERCHANT_VKEY') || !Configuration::deleteByName('MOLPAY_MERCHANT_SKEY') || !Configuration::deleteByName('MOLPAY_MERCHANT_ID') || !Configuration::deleteByName('MOLPAY_ENVIRONMENT') || !Configuration::deleteByName('MOLPAY_EXTENDED_VCODE') || !parent::uninstall())
			return false;
		else
			return true;
	}

	/**
	 * Validate the form submited by Fiuu configuration setting
	 * 
	 */
	protected function _postValidation() {
		if (Tools::isSubmit('btnSubmit')) {
			if (!Tools::getValue('merchant_id'))
				$this->_postErrors[] = $this->l('Merchant ID is required');
			else if (!Tools::getValue('merchant_vkey'))
				$this->_postErrors[] = $this->l('Merchant VKey is required.');
			else if (!Tools::getValue('merchant_skey'))
                $this->_postErrors[] = $this->l('Merchant SKey is required.');	
			else if (!Tools::getValue('environment'))
				$this->_postErrors[] = $this->l('Environment Type is required.');
		}
	}

	/**
	 * Save/update the Fiuu configuration setting
	 * 
	 */
	protected function _postProcess() {
		if (isset($_POST['btnSubmit'])) {
			Configuration::updateValue('MOLPAY_MERCHANT_ID', Tools::getValue('merchant_id'));
			Configuration::updateValue('MOLPAY_MERCHANT_VKEY', Tools::getValue('merchant_vkey'));
            Configuration::updateValue('MOLPAY_MERCHANT_SKEY', Tools::getValue('merchant_skey'));
			Configuration::updateValue('MOLPAY_ENVIRONMENT', Tools::getValue('environment'));
			Configuration::updateValue('MOLPAY_EXTENDED_VCODE', (int)Tools::getValue('extended_vcode'));
			foreach( $this->molpay_channels As $k => $v )
				Configuration::updateValue($k."_on", Tools::getValue($k."_on"));
		}
		$this->_html .= $this->displayConfirmation($this->l('Settings updated'));
	}

	/**
	 * Display notification after saving the Fiuu configuration setting
	 * 
	 */
	private function _displayMOLPay() {
		return $this->display(__FILE__, 'infos.tpl');
	}

	/**
	 * Display the Fiuu configuration setting. <call private method>
	 * 
	 * @return string
	 */
	public function getContent()
	{

		if (Tools::isSubmit('btnSubmit'))
		{
			$this->_postValidation();
			if (!count($this->_postErrors))
				$this->_postProcess();
			else
				foreach ($this->_postErrors as $err)
					$this->_html .= $this->displayError($err);
		}
		else
			$this->_html .= '<br />';


		$this->_html .= $this->_displayMOLPay();
		$this->_html .= $this->renderForm();

		return $this->_html;
	}

	/**
	 * Hook the payment form to the prestashop Payment method. Display in payment method selection
	 * 
	 * @param array $params
	 * @return string
	 */
	public function hookPaymentOptions($params) {
		if (!$this->active)
			return;
		if (!$this->checkCurrency($params['cart']))
			return;

		$currency_obj = $this->context->currency;
		$currency_code = $currency_obj->iso_code;
		
		$av_channels = array();
		foreach( $this->molpay_channels As $k => $v ) {
			if( Configuration::get($k."_on") && in_array($currency_code,$v['currency']) ) {
				foreach ($v as $kk => $vv) {
					if ( $kk == 'logo' ){
						$v['logo'] = $this->_path.$v['logo'];
					}
					$av_channels[ $k ] = $v;
				}
			}
				
		}

		// Sandbox uses the latest seamless script; production uses version 3.28
		$js_version = (Configuration::get('MOLPAY_ENVIRONMENT') == 'Sandbox') ? 'latest' : '3.28';
		$js_file = $this->getPaymentHost().'/RMS/API/seamless/'.$js_version.'/js/MOLPay_seamless.deco.js';
		
		$this->smarty->assign(array(
				'seamless_js_file' => $js_file,
				'av_channels' => $av_channels,
				'this_path' => $this->_path
		));

           $newOption = new PaymentOption();
           $newOption->setModuleName($this->name)
                     ->setCallToActionText($this->l('Fiuu'))
                     ->setAdditionalInformation($this->fetch('module:molpay/views/templates/front/payment_infos.tpl'))
                     ->setForm($this->fetch('module:molpay/views/templates/front/payment_form.tpl'));

           return [$newOption];
        }
	////

	/**
	 * Hook the payment return to the prestashop payment return method
	 * 
	 * @param array $params
	 * @return string
	 */
	public function hookPaymentReturn($params) {
		if (!$this->active)
			return;
		
		$state = $params['order']->getCurrentState();
		if ($state == Configuration::get('PS_OS_PAYMENT')) {
			$this->smarty->assign(array(
				'shop_name' => $this->context->shop->name,
				'status' => '00',
				'merchantID' => Configuration::get('MOLPAY_MERCHANT_ID'),
				'id_order' => $params['order']->id
			));
			if(isset($params['order']->reference) && !empty($params['order']->reference))
					$this->smarty->assign('reference', $params['order']->reference);
		}		
		else if ($state == Configuration::get('PS_OS_PREPARATION')) {
			$this->smarty->assign(array(
					'shop_name' => $this->context->shop->name,
					'status' => '22',
					'merchantID' => Configuration::get('MOLPAY_MERCHANT_ID'),
					'id_order' => $params['order']->id
			));
			if (isset($params['order']->reference) && !empty($params['order']->reference))
				$this->smarty->assign('reference', $params['order']->reference);
		}
		else if ($state == Configuration::get('PS_OS_ERROR')) {
			$this->smarty->assign(array(
					'shop_name' => $this->context->shop->name,
					'status' => '11',
					'merchantID' => Configuration::get('MOLPAY_MERCHANT_ID'),
					'id_order' => $params['order']->id
			));
			if (isset($params['order']->reference) && !empty($params['order']->reference))
				$this->smarty->assign('reference', $params['order']->reference);
		}
		else
			$this->smarty->assign('status', 'other');
        
		$this->smarty->assign('returnipn_url', $this->getReturnIpnUrl());
		return $this->fetch('module:molpay/views/templates/hook/payment_return.tpl');
	}

	/**
	 * Check the currency
	 * 
	 * @param object $cart
	 * @return boolean
	 */
	public function checkCurrency($cart) {
		$currency_order = new Currency($cart->id_currency);
		$currencies_module = $this->getCurrency($cart->id_currency);

		if (is_array($currencies_module))
			foreach ($currencies_module as $currency_module)
				if ($currency_order->id == $currency_module['id_currency'])
					return true;
		return false;
	}	

	public function renderForm()
	{
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Account details'),
					'icon' => 'icon-envelope'
				),
				'input' => array(
					array(
						'type' => 'text',
						'label' => $this->l('Merchant ID'),
						'name' => 'merchant_id',
						'required' => true
					),
					array(
						'type' => 'text',
						'label' => $this->l('Verify Key'),
						'name' => 'merchant_vkey',
						'required' => true
					),
					array(
						'type' => 'text',
						'label' => $this->l('Secret Key'),
						'name' => 'merchant_skey',
						'required' => true
					),
					array(
						'type' => 'select',
						'label' => $this->l('Environment Type'),
						'desc' => $this->l('Default will be Sandbox'),
						'name' => 'environment',
						'required' => true,
						'options' => array(
							'query' => array(
										array('environment' => 'Sandbox','name' => 'Sandbox'),
										array('environment' => 'Production','name' => 'Production'),
										),                           
							'id' => 'environment',
							'name' => 'name'
						)
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Extended VCode'),
						'desc' => $this->l('Adds the currency to the VCode. Enable only if Extended VCode is also enabled for your account in the Fiuu merchant portal. Default: No.'),
						'name' => 'extended_vcode',
						'is_bool' => true,
						'values' => array(
							array('id' => 'extended_vcode_on', 'value' => 1, 'label' => $this->l('Yes')),
							array('id' => 'extended_vcode_off', 'value' => 0, 'label' => $this->l('No')),
						)
					)
				),
				'submit' => array(
					'title' => $this->l('Save'),
				)
			),
		);
		
		// Channels: one panel per group, inside the same form (setting keys stay "<channel>_on")
		$grouped = array();
		$listed = array();
		foreach( $this->molpay_channel_groups As $group => $keys ) {
			foreach( $keys As $k ) {
				if( isset($this->molpay_channels[$k]) ) {
					$grouped[$group][] = $k;
					$listed[$k] = true;
				}
			}
		}
		foreach( $this->molpay_channels As $k => $v ) {
			if( !isset($listed[$k]) )
				$grouped['Others'][] = $k;
		}

		$channel_forms = array();
		foreach( $grouped As $group => $keys ) {
			$inputs = array(
				array(
					'type' => 'html',
					'name' => 'select_all_'.count($channel_forms),
					'html_content' => '<a href="#" onclick="$(this).closest(\'.panel\').find(\'input[type=checkbox]\').prop(\'checked\', true); return false;">'.$this->l('Select all').'</a>'
						.' | <a href="#" onclick="$(this).closest(\'.panel\').find(\'input[type=checkbox]\').prop(\'checked\', false); return false;">'.$this->l('Clear all').'</a>'
				)
			);
			foreach( $keys As $k ) {
				$v = $this->molpay_channels[$k];
				$inputs[] = array(
					'type' => 'checkbox',
					'name' => $k,
					'values' => array(
						'query' => array(
							array(
								'id' => 'on',
								'name' => $this->l($v['name'])." <small>(".implode(", ", $v['currency']).")</small>",
								'val' => '1'
							),
						),
						'id' => 'id',
						'name' => 'name'
					)
				);
			}
			$channel_forms[] = array(
				'form' => array(
					'legend' => array(
						'title' => $this->l('Channels').': '.$this->l($group).' ('.count($keys).')',
						'icon' => 'icon-credit-card'
					),
					'input' => $inputs,
					'submit' => array(
						'title' => $this->l('Save'),
					)
				)
			);
		}

		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->id = (int)Tools::getValue('id_carrier');
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'btnSubmit';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$helper->tpl_vars = array(
			'fields_value' => $this->getConfigFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id
		);

		return $helper->generateForm(array_merge(array($fields_form), $channel_forms));
	}

	public function getConfigFieldsValues()
	{
		$MOLPAY_ENVIRONMENT = Configuration::get('MOLPAY_ENVIRONMENT');
		if( empty($MOLPAY_ENVIRONMENT) )
			$MOLPAY_ENVIRONMENT = "Sandbox";
		
		
		$result = array(
			'merchant_id'	=> Tools::getValue('merchant_id', Configuration::get('MOLPAY_MERCHANT_ID')),
			'merchant_vkey' => Tools::getValue('merchant_vkey', Configuration::get('MOLPAY_MERCHANT_VKEY')),
			'merchant_skey' => Tools::getValue('merchant_skey', Configuration::get('MOLPAY_MERCHANT_SKEY')),
			'environment' 	=> Tools::getValue('environment', $MOLPAY_ENVIRONMENT),
			'extended_vcode' => (int)Tools::getValue('extended_vcode', Configuration::get('MOLPAY_EXTENDED_VCODE')),
		);
		
		foreach( $this->molpay_channels As $k => $v )
			$result[ $k."_on" ] = Tools::getValue($k."_on", Configuration::get($k."_on"));

		return $result;
	}

	/**
	 * Fiuu payment host for the selected environment
	 * 
	 * @return string
	 */
	public function getPaymentHost() {
		return (Configuration::get('MOLPAY_ENVIRONMENT') == 'Sandbox') ? 'https://sandbox-payment.fiuu.com' : 'https://pay.fiuu.com';
	}

	/**
	 * Fiuu return IPN URL for the selected environment
	 * 
	 * @return string
	 */
	public function getReturnIpnUrl() {
		return $this->getPaymentHost().'/RMS/API/chkstat/returnipn.php';
	}
}
?>