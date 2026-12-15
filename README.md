[Shopping Cart Plugins] – Fiuu PrestaShop
=====================

<img src="https://user-images.githubusercontent.com/38641542/74424141-5a900f80-4e8c-11ea-9452-dfd4d9ae1361.jpg">

The Fiuu PrestaShop Plugin makes it easy to add Fiuu payment gateway to your PrestaShop shopping cart.

Prerequisites
-------------

* PrestaShop 1.7 (tested on 1.7.8.11).
* Fiuu Production or Sandbox account, with the Merchant ID, Verify Key and Secret Key from the Fiuu merchant portal.


Download
-----

[Fiuu Seamless for PrestaShop 1.7](https://github.com/FiuuPayment/Shopping-Cart-Plugins-Fiuu_Prestashop/tree/master/Fiuu%20Seamless%20for%20PrestaShop%201.7)


Installations Guidance for PrestaShop Module
-----------------------------

1. Copy the `modules/molpay` folder into the `modules` folder of your PrestaShop installation.
2. In the PrestaShop admin, go to **Modules → Module Manager**, find **Fiuu** and click **Install**.
3. Click **Configure** and fill in:
   - Merchant ID, Verify Key and Secret Key.
   - Environment: **Production** for live payments, **Sandbox** for testing.
   - Extended VCode: **Yes** only if Extended VCode is also enabled for your account in the Fiuu merchant portal.
   - The payment channels to show at checkout.
4. In the Fiuu merchant portal, set:
   - Callback URL: `https://<your-shop-domain>/index.php?fc=module&module=molpay&controller=callback_ipn`
   - Notification URL: `https://<your-shop-domain>/index.php?fc=module&module=molpay&controller=notification_ipn`


Contribution
------------

You can contribute to this plugin by sending the pull request to this repository.


## Resources
- GitHub:     https://github.com/FiuuPayment
- Website:    https://fiuu.com/
- Twitter:    https://twitter.com/FiuuPayment
- YouTube:    https://www.youtube.com/@FiuuPayment
- Facebook:   https://www.facebook.com/FiuuPayment/
- Instagram:  https://www.instagram.com/FiuuPayment/


## Support

Submit issue to this repository or email to our support@fiuu.com

Merchant Technical Support / Customer Care : support@fiuu.com<br>
Sales/Reseller Enquiry : sales@fiuu.com<br>
Marketing Campaign : marketing@fiuu.com<br>
Channel/Partner Enquiry : channel@fiuu.com<br>
Media Contact : media@fiuu.com<br>
R&D and Tech-related Suggestion : technical@fiuu.com<br>
Abuse Reporting : abuse@fiuu.com


Additional Information
----------------------

[Critical Vulnerability in PrestaShop SQL Manager](https://www.csa.gov.sg/alerts-advisories/alerts/2023/al-2023-056)
