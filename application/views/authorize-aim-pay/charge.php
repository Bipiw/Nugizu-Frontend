<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<section class="payment-section">
    <div class="payable-amount">
        <div class="payable-amount-head">
            <div class="payable-amount-logo">
                <?php $this->includeTemplate('_partial/paymentPageLogo.php', array('siteLangId' => $siteLangId)); ?>
            </div>
            <div class="payable-amount-total">
                <p> <span class="label"> <?php echo Labels::getLabel('LBL_Total_Payable', $siteLangId); ?>:</span>
                    <span class="value"> <?php echo CommonHelper::displayMoneyFormat($paymentAmount) ?> </span>
                </p>
                <p> <span class="label"> <?php echo Labels::getLabel('LBL_Order_Invoice', $siteLangId); ?>: </span>
                    <span class="value"><?php echo $orderInfo["order_number"]; ?></span>
                </p>
            </div>
        </div>
        <div class="payable-amount-body from-payment">
            <form name="AuthorizeFormJs" method="post"
                action="https://<?= FatApp::getConfig('CONF_TRANSACTION_MODE') ? 'accept' : 'test' ?>.authorize.net/payment/payment">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="text-center m-2">
                    <p class="p-2"><?php echo Labels::getLabel('LBL_REDIRECTS_YOU_TO_PAYMENT_PAGE', $siteLangId); ?></p>
                    <button type="submit" class="btn btn-brand m-2">
                        <?php echo Labels::getLabel('LBL_PAY', $langId) ?>
                    </button>
                </div>
            </form>
            <?php if (CommonHelper::getCurrencyId() != FatApp::getConfig('CONF_CURRENCY', FatUtility::VAR_INT, 1)) { ?>
                <p class="form-text text-muted mt-4"><?php echo CommonHelper::currencyDisclaimer($siteLangId, $paymentAmount); ?> </p>
            <?php } ?>
        </div>
    </div>
</section>
<script type="text/javascript">
    $(function() {
        setTimeout(function() {
            $('form[name="AuthorizeFormJs"]').submit();
        }, 2000);
    });
</script>
<?php include(CONF_THEME_PATH . '_partial/footer-part/fonts.php'); ?>