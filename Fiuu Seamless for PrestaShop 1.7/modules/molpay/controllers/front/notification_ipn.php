<?php
/**
* Fiuu Prestashop Plugin
*
* @package Payment Method
* @author Fiuu Technical Team <technical@fiuu.com>
*
*/
require_once dirname(__FILE__).'/callback_ipn.php';

/**
 * Notification URL: index.php?fc=module&module=molpay&controller=notification_ipn
 * Handled in the same way as the callback (callback_ipn.php).
 */
class MOLPaynotification_ipnModuleFrontController extends MOLPaycallback_ipnModuleFrontController {
}
