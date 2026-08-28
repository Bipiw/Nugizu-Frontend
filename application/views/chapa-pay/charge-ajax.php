<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="text-center" id="paymentFormElement-js">
	<h6><?php echo Labels::getLabel('LBL_PROCEED_TO_PAYMENT_?', $siteLangId); ?></h6>
	<a class="btn btn-brand btn-wide" href="<?php echo $checkoutUrl; ?>"><?php echo Labels::getLabel('LBL_Pay_Now', $siteLangId); ?></a>
</div>
