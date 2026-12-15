{*
* Fiuu Prestashop Plugin
*
* Hidden form submitted by PrestaShop's "Place order" button.
* The channel is set from the visible list in payment_infos.tpl.
*}
<form id="frm_molpay" method="POST" action="{$link->getModuleLink('molpay', 'payment')|escape:'html'}" role="molpayseamless">
  <input type="hidden" id="molpay_payment_options" name="payment_options" value="">
</form>
