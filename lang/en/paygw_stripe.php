<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'paygw_stripe', language 'en'
 *
 * @package    paygw_stripe
 * @copyright  Alex Morris <alex@navra.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['actions'] = 'Actions';
$string['allowpromotioncodes'] = 'Allow Promotion Codes';
$string['alreadydeliveredcourse'] = 'This course is already delivered to you, if you believe there has been an error contact your site administrator.';
$string['anchoredbilling'] = 'Use the start of the subscription interval as a fixed billing date.';
$string['anchoredbilling_help'] =
    'E.g. For a monthly subscription, billing will be done every 1st of the month. If a user subscribes in the middle of the month, they will be charged a prorated amount covering from the registration day to the end of the month';
$string['apikey'] = 'Publishable Key';
$string['apikey_help'] = 'The API key that we use to identifier ourselves with Stripe';
$string['apiwebhookerror'] = 'There was an error while creating a webhook using the given API keys.';
$string['cancel'] = 'Cancel';
$string['cancelsubscription'] = 'Cancel subscription';
$string['cancelsubscriptionconfirm'] = 'Are you sure you wish to cancel this subscription?';
$string['cancelsubscriptionconfirmgeneric'] = 'Are you sure you wish to cancel this subscription?';
$string['cancelsubscriptionconfirmuntil'] = 'Are you sure you wish to cancel this subscription? It will end on {$a}. Until then you keep access to the courses and can resume the subscription on the subscriptions page.';
$string['cancelsubscriptions'] = 'Change Subscriptions';
$string['changeplan'] = 'Change plan';
$string['changeplannotoffered'] = 'This subscription cannot be switched to another plan during the paid period. To move to another plan, cancel the subscription – it stays active until {$a} – and buy the new plan after it ends.';
$string['changeplannotofferedgeneric'] = 'This subscription cannot be switched to another plan during the paid period. To move to another plan, cancel the subscription and buy the new plan after it ends.';
$string['changeplanunavailable'] = 'Changing the plan is not available right now. Please try again later or contact us.';
$string['collectbillingaddress'] = 'Collect billing address';
$string['collectbillingaddress_desc'] = 'Require billing address in checkout';
$string['customerdescription'] = 'Moodle User ID: {$a}';
$string['customerdescriptionuser'] = 'Moodle User ID: {$a}';
$string['customsubscriptioninterval'] = 'Custom Subscription Period';
$string['customsubscriptioninterval:day'] = 'Day';
$string['customsubscriptioninterval:month'] = 'Month';
$string['customsubscriptioninterval:week'] = 'Week';
$string['customsubscriptioninterval:year'] = 'Year';
$string['customsubscriptionintervalcount'] = 'Custom Subscription Period Interval';
$string['customsubscriptionintervalcount_help'] = '';
$string['defaulttaxbehavior'] = 'Default tax behavior';
$string['defaulttaxbehavior_help'] = 'Default behavior of tax (inclusive, exclusive) for Stripe Tax. Only applies to the automatic tax mode; for manual tax rates this is set on the tax rate itself in the Stripe dashboard.';
$string['enableautomatictax'] = 'Enable automatic tax';
$string['enableautomatictax_desc'] = 'Automatic tax must be enabled and configured in the Stripe dashboard.';
$string['failedtosetdefaultpaymentmethod'] = 'Failed to set up a payment method for subscription, please try again.';
$string['fee'] = 'Fee';
$string['forcedlocale'] = 'Force locale';
$string['forcedlocale_desc'] = 'Force locale for checkout, invoices, any Stripe related pages. If empty we will attempt to use the users locale pulled from the Moodle language settings.';
$string['gatewaydescription'] = 'Stripe is an authorised payment gateway provider for processing credit card transactions.';
$string['gatewayname'] = 'Stripe';
$string['invalidinvoicebankcountry'] = 'Select a supported EUR bank country: DE, FR, IE or NL.';
$string['invalidinvoicebinding'] = 'The Stripe invoice does not match the original purchase. Please contact the site administrator.';
$string['invalidinvoicecontinuation'] = 'This billing-details link is invalid, expired or cancelled. Please restart your purchase.';
$string['invalidsessionbinding'] = 'This payment session does not match the requested item.';
$string['invoicealreadyactive'] = 'A billing flow or unpaid invoice already exists for this purchase. Complete or cancel the current flow, or use the existing invoice, before starting another.';
$string['invoicebankcountry'] = 'Bank country for EUR invoices';
$string['invoicebankcountry_help'] = 'New EUR invoice purchases retain the payment methods Stripe resolves from the invoice settings and additionally offer EU bank transfer. Choose the country of the bank details generated by Stripe: Germany, France, Ireland or the Netherlands. The default is Germany (DE). This is not the customer billing country. The choice is saved when the purchase starts. Other currencies continue to use the Stripe invoice payment settings.';
$string['invoicebillingcancelled'] = 'You returned from the billing-details step. No new invoice was created by this return.';
$string['invoicebillingincomplete'] = 'Please save your billing name, email and address in Stripe before continuing.';
$string['invoicebusy'] = 'This invoice is being processed. Please try again shortly.';
$string['invoicecreation'] = 'Automatic Invoices';
$string['invoicecreation_desc'] = 'Generate post-purchase invoice for one-time payments';
$string['invoicedeliveryfailed'] = 'The paid order could not be delivered. Stripe will retry the notification.';
$string['invoiceemailfailed'] = 'The invoice was finalized, but its email request could not be confirmed. Please reload this page to retry the same invoice. If the problem persists, contact the site administrator.';
$string['invoiceemailrecoveryrequired'] = 'The invoice email status needs review. Please ask the site administrator to check the invoice in Stripe before sending it again.';
$string['invoicepaymentmethodsfailed'] = 'The invoice payment options could not be prepared. Please reload this page to retry the same invoice. No invoice email has been requested yet. If the problem persists, contact the site administrator.';
$string['invoicepromotionapply'] = 'Apply code';
$string['invoicepromotionchanged'] = 'The code changed while it was being checked. Please apply the current code again.';
$string['invoicepromotionchecking'] = 'Checking code...';
$string['invoicepromotioncode'] = 'Promotion code';
$string['invoicepromotioncode_help'] = 'Optional. Enter a Stripe promotion code and apply it before continuing. The discount applies to Stripe invoice payments only.';
$string['invoicepromotioncodes'] = 'Allow promotion codes for invoice payments';
$string['invoicepromotioncodes_help'] = 'Show an optional code field in the payment gateway popup when Stripe is selected. Direct payment links show a code-entry page instead. Codes are checked using Stripe and applied before invoice finalization. Existing invoices retain their original discount and amount.';
$string['invoicepromotioncontinue'] = 'Continue to billing details';
$string['invoicepromotioncontinueexisting'] = 'Continue with existing invoice';
$string['invoicepromotiondisabled'] = 'Promotion codes for this invoice payment are no longer enabled. Please restart the payment.';
$string['invoicepromotionestimate'] = 'Estimated amount after discount: {$a}. Final taxes and rounding are calculated on your invoice.';
$string['invoicepromotionexpired'] = 'Your previous selection has expired or the purchase details changed. Please enter your code again, or continue with the field empty.';
$string['invoicepromotionintro'] = 'Enter an optional promotion code before continuing to your billing details. Leave the field empty to continue without a discount.';
$string['invoicepromotioninvalid'] = 'This promotion code is invalid, expired or not available for this customer, currency or course.';
$string['invoicepromotionlocked'] = 'An invoice already exists for this purchase with a different promotion selection. Use the existing invoice, or have it voided before starting a new purchase.';
$string['invoicepromotionratelimit'] = 'Too many promotion code checks. Please wait a minute and try again.';
$string['invoicepromotionresume'] = 'Invoice creation has already started for this purchase. Continue with the existing invoice to retain its original discount and amount. A new code cannot be applied.';
$string['invoicepromotiontitle'] = 'Invoice payment and promotion code';
$string['invoicepromotionunavailable'] = 'The promotion code could not be checked at the moment. Please try again.';
$string['invoicepromotionwithout'] = 'Continue without a discount. Amount before final tax calculation: {$a}.';
$string['invoicerecoveryrequired'] = 'This invoice attempt needs review. Please ask the site administrator to check Stripe before retrying the purchase.';
$string['invoiceunavailable'] = 'This invoice is unavailable. Please contact the site administrator or restart your purchase if it was voided.';
$string['manualtaxrate'] = 'Manual tax rate ID';
$string['manualtaxrate_help'] = 'The ID of a Stripe Tax Rate to apply to every line item, in the form <code>txr_...</code>. Create the rate in the Stripe Dashboard under Product catalogue &gt; Tax rates (set the country, percentage, and whether it is inclusive or exclusive there). The ID is mode-specific: a test-mode rate ID is not valid in live mode, so use the rate created in the same Stripe account/mode as this gateway\'s keys. Only used when the tax mode is "Manual tax rate".';
$string['manualtaxrate_required'] = 'A tax rate ID is required when the tax mode is set to "Manual tax rate".';
$string['messageprovider:payment_failed'] = 'Failed delayed payment notification';
$string['messageprovider:payment_successful'] = 'Successful delayed payment confirmation notification';
$string['moreactions'] = 'More actions';
$string['payment:failed:message'] = 'Your payment failed to clear, please check your payment details and try again.';
$string['payment:failed:subject'] = 'Payment failed';
$string['payment:successful:message'] = 'Your payment was successful, you can now visit {$a->url}';
$string['payment:successful:subject'] = 'Payment successful';
$string['paymentcancelled'] = 'Payment was cancelled';
$string['paymenterror'] = 'There was an error processing your payment, please contact the site administrator for help';
$string['paymentmethod:alipay'] = 'Alipay';
$string['paymentmethod:bancontact'] = 'Bancontact';
$string['paymentmethod:card'] = 'Card';
$string['paymentmethod:eps'] = 'EPS';
$string['paymentmethod:giropay'] = 'giropay';
$string['paymentmethod:ideal'] = 'iDEAL';
$string['paymentmethod:klarna'] = 'Klarna';
$string['paymentmethod:netbanking'] = 'NetBanking';
$string['paymentmethod:nz_bank_account'] = 'NZ BECS Direct Debit';
$string['paymentmethod:p24'] = 'P24';
$string['paymentmethod:paypal'] = 'PayPal';
$string['paymentmethod:sepa_debit'] = 'SEPA Direct Debit';
$string['paymentmethod:sofort'] = 'Sofort';
$string['paymentmethod:twint'] = 'TWINT';
$string['paymentmethod:upi'] = 'UPI';
$string['paymentmethod:wechat_pay'] = 'WeChat Pay';
$string['paymentmethodconfiguration'] = 'Payment Method Configuration';
$string['paymentmethodconfiguration_help'] = 'Select a Stripe Payment Method configuration to use for this gateway. Update your payment methods in the Stripe dashboard.';
$string['paymentmethodconfigurationlink'] = 'Manage your payment methods on the <a href="https://dashboard.stripe.com/settings/payment_methods">Stripe dashboard settings page</a>.';
$string['paymentmethodconfigurationsavekeysfirst'] = 'Save your Stripe API keys first, then select a payment method configuration.';
$string['paymentmethods'] = 'Payment Methods';
$string['paymentnotcompleted'] = 'The payment was not completed, so no access was granted. You can try again.';
$string['paymentpending'] = 'Payment is pending, you will be enrolled when the payment has cleared.';
$string['paymentsuccessful'] = 'Payment was successful';
$string['paymenttype'] = 'Payment Type';
$string['paymenttype:invoice'] = 'Invoice payment';
$string['paymenttype:onetime'] = 'One Time';
$string['paymenttype:subscription'] = 'Subscription';
$string['paymenttype_help'] = 'Invoice payment collects billing details in Stripe first, then emails and opens a standalone invoice due in 14 days. Stripe sends the email to the billing email address. Course access is granted only when Stripe reports the invoice paid. To accept codes before invoice creation, enable Allow promotion codes for invoice payments. Checkout promotion and payment-method settings are separate.';
$string['planchanged'] = 'The subscription plan has been changed.';
$string['pluginname'] = 'Stripe';
$string['pluginname_desc'] = 'The Stripe plugin allows you to receive payments via Stripe.';
$string['privacy:metadata:stripe_checkout_sessions'] = 'Stores payment checkout data to track payment history';
$string['privacy:metadata:stripe_checkout_sessions:userid'] = 'Moodle user ID';
$string['privacy:metadata:stripe_customers'] = 'Stores the relation from Moodle users to Stripe customer objects';
$string['privacy:metadata:stripe_customers:billingmanaged'] = 'Whether billing identity is maintained in Stripe instead of the Moodle profile';
$string['privacy:metadata:stripe_customers:customerid'] = 'Customer ID returned from Stripe';
$string['privacy:metadata:stripe_customers:userid'] = 'Moodle user ID';
$string['privacy:metadata:stripe_intents'] = 'Stores payment intent data to track payment history';
$string['privacy:metadata:stripe_intents:userid'] = 'Moodle user ID';
$string['privacy:metadata:stripe_invoices'] = 'Stores pending billing flows and their Stripe invoice, purchase and payment references. Billing identity and tax information remain in Stripe.';
$string['privacy:metadata:stripe_invoices:amounttotal'] = 'Invoice total in the smallest currency unit';
$string['privacy:metadata:stripe_invoices:banktransfercountry'] = 'Bank country selected for the EUR invoice purchase';
$string['privacy:metadata:stripe_invoices:customerid'] = 'Stripe customer ID';
$string['privacy:metadata:stripe_invoices:delivered'] = 'Whether the purchase has been delivered';
$string['privacy:metadata:stripe_invoices:emailstatus'] = 'Status of the invoice email request to Stripe';
$string['privacy:metadata:stripe_invoices:invoiceid'] = 'Stripe invoice ID';
$string['privacy:metadata:stripe_invoices:paymentmethods'] = 'Stripe payment methods saved for this invoice';
$string['privacy:metadata:stripe_invoices:paymentmethodstatus'] = 'Status of preparing invoice payment options';
$string['privacy:metadata:stripe_invoices:promotioncodeid'] = 'Stripe promotion code applied to this invoice';






$string['privacy:metadata:stripe_invoices:status'] = 'Billing flow or invoice status';
$string['privacy:metadata:stripe_invoices:timeemailsent'] = 'Time Stripe accepted the invoice email request';
$string['privacy:metadata:stripe_invoices:timeemailstarted'] = 'Time of the first invoice email attempt';
$string['privacy:metadata:stripe_invoices:userid'] = 'Moodle user ID';

$string['privacy:metadata:stripe_subscriptions'] =
    'Stores the relation from subscriptions in Moodle to Stripe subscription objects';
$string['privacy:metadata:stripe_subscriptions:delivered'] = 'Whether initial subscription access has been delivered';
$string['privacy:metadata:stripe_subscriptions:userid'] = 'Moodle user ID';

$string['product'] = 'Product';
$string['profilecat'] = 'Stripe Payment Subscriptions';
$string['purchasereference'] = 'Purchase {$a->component} / {$a->paymentarea} / {$a->itemid}';
$string['purchaseunavailable_alreadyenrolled'] = 'You already have active access, so there is nothing to pay for.';
$string['purchaseunavailable_alreadysubscribed'] = 'You already have a subscription, so there is no need to buy another one. You can check its status below and, if it has been cancelled, resume it until the end of the paid period.';
$string['purchaseunavailable_coursehidden'] = 'This course is no longer available for purchase.';
$string['purchaseunavailable_ended'] = 'Enrolment in this course has ended, so it can no longer be purchased.';
$string['purchaseunavailable_enroldisabled'] = 'Enrolment in this course is closed, so it cannot be purchased.';
$string['purchaseunavailable_enrolsuspended'] = 'Your access to this course is suspended, so it cannot be purchased. Please contact the site administrator.';
$string['purchaseunavailable_notstarted'] = 'Enrolment in this course has not started yet, so it cannot be purchased now.';
$string['resumesubscription'] = 'Resume';
$string['scheduledrenewal'] = 'Scheduled Renewal';
$string['secretkey'] = 'Secret Key';
$string['secretkey_help'] = 'Secret key to authenticate with Stripe';
$string['sessionmismatch'] = 'This payment does not belong to this purchase or to this account, so no access was granted. If you have been charged, please contact the site administrator.';
$string['status'] = 'Status';
$string['stripeaccount'] = 'Stripe account ID';
$string['stripeaccount_help'] = 'For creating the direct charge branding page';
$string['stripeinvoices'] = 'Manage Stripe invoices and receipts';
$string['subscriptionactionerror'] = 'The subscription could not be changed right now. Please try again later or contact the site administrator.';
$string['subscriptionalreadycancelled'] = 'This subscription had already been cancelled. Its status has been updated.';
$string['subscriptioncancelled'] = 'The subscription has been cancelled.';
$string['subscriptioncancelscheduled'] = 'The subscription will end on {$a}. Until then you keep access to the courses and can resume it on this page.';
$string['subscriptiondeliveryfailed'] = 'The subscription order could not be delivered. Please try again or contact the site administrator.';
$string['subscriptionendson'] = 'Cancelled – active until {$a}';
$string['subscriptionerror'] = 'There was an error creating the subscription, please contact the site administrator for help';
$string['subscriptioninterval'] = 'Subscription Period';
$string['subscriptioninvalid'] = 'Invalid subscription, please contact the site administrator for help';

$string['subscriptionnotresumable'] = 'This subscription has already ended and cannot be resumed.';
$string['subscriptionperiod:custom'] = 'Custom';
$string['subscriptionperiod:daily'] = 'Daily';
$string['subscriptionperiod:every3months'] = 'Every 3 Months';
$string['subscriptionperiod:every6months'] = 'Every 6 Months';
$string['subscriptionperiod:monthly'] = 'Monthly';
$string['subscriptionperiod:weekly'] = 'Weekly';
$string['subscriptionperiod:yearly'] = 'Yearly';

$string['subscriptionresumed'] = 'The subscription has been resumed and will renew on {$a}.';
$string['subscriptions'] = 'Subscriptions';
$string['subscriptionssubheading'] =
    'This page lists your subscriptions. You can change the plan or the payment method, or cancel a subscription here – a cancelled subscription runs until the end of the paid period and you keep access to the courses until then.';

$string['subscriptionstatus:active'] = 'Active';
$string['subscriptionstatus:canceled'] = 'Cancelled';
$string['subscriptionstatus:incomplete'] = 'Incomplete';
$string['subscriptionstatus:incomplete_expired'] = 'Expired';
$string['subscriptionstatus:past_due'] = 'Payment Past Due';
$string['subscriptionstatus:paused'] = 'Paused';
$string['subscriptionstatus:trialing'] = 'Trialing';
$string['subscriptionstatus:unpaid'] = 'Unpaid';

$string['subscriptionsuccessful'] = 'Successfully subscribed. You can manage your Stripe Payment subscriptions from your profile page.';

$string['task_reconcilesubscriptions'] = 'Reconcile subscription statuses with Stripe';
$string['task_reconcilesubscriptions_incomplete'] = '{$a} subscription(s) could not be checked in Stripe - see the task log.';
$string['taxbehavior:exclusive'] = 'Exclusive';
$string['taxbehavior:inclusive'] = 'Inclusive';

$string['taxmode'] = 'Tax mode';
$string['taxmode:automatic'] = 'Stripe Tax (automatic)';
$string['taxmode:manual'] = 'Manual tax rate';
$string['taxmode:none'] = 'No tax';
$string['taxmode_help'] = 'How the plugin handles VAT/tax on payments. These modes are mutually exclusive (Stripe does not allow combining automatic tax with manual tax rates):<br/>
<b>No tax</b> – the plugin adds no tax.<br/>
<b>Stripe Tax (automatic)</b> – Stripe calculates tax automatically based on your registrations and the customer\'s location. Requires Stripe Tax to be set up in the Dashboard (origin address, tax registrations, and a product tax code other than the default non-taxable one).<br/>
<b>Manual tax rate</b> – a fixed tax rate you created in the Stripe Dashboard (e.g. Polish VAT 23%) is applied to every line item. This is the free "Tax rates" feature and does not require Stripe Tax.';
$string['trialperiod'] = 'Trial Period';
$string['trialperiod_help'] = 'E.g. the first interval is free. If the subscription is created on the 24th April, a month is free and billing starts on the 24th May.<br/>
    If billing happens at the start of the interval (e.g. on the 1st of the month), the pro-rated amount is waved. If a user registers on the 24th April, April is free and billing starts on the 1st May';
$string['updatepaymentmethod'] = 'Update Payment Method';

$string['usedynamicpaymentmethods'] = 'Use dynamic payment methods';
$string['usedynamicpaymentmethods_desc'] = 'Let Stripe automatically display the payment methods that are enabled in your Stripe Dashboard (Settings &gt; Payment methods), filtered by currency, amount and customer location. When enabled, the manual "Payment Methods" list below is ignored.';
$string['usedynamicpaymentmethods_help'] = 'When enabled, the plugin no longer sends a fixed list of payment methods to Stripe. Instead it relies on the payment methods you have turned on and ordered in the Stripe Dashboard. This lets you add or remove methods (for example BLIK, P24, Apple Pay, Google Pay) without changing any plugin settings. When disabled, only the methods selected in the "Payment Methods" list are offered.';
