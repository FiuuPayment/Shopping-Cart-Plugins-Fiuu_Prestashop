<?php
/**
* Fiuu Prestashop Plugin
*
* @package Payment Method
* @author Fiuu Technical Team <technical@fiuu.com>
*
*/
if (!defined('_PS_VERSION_')) {
	exit;
}

/**
 * Add the "Awaiting Fiuu payment" order status
 *
 * @param MOLPay $module
 * @return boolean
 */
function upgrade_module_3_1_0($module) {
	return $module->getPendingState() > 0;
}
