<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<form method="post"
    action="https://<?= FatApp::getConfig('CONF_TRANSACTION_MODE') ? 'accept' : 'test' ?>.authorize.net/payment/payment">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token) ?>">
    <div class="text-center m-2">
    <p class="p-2"><?php echo Labels::getLabel('LBL_REDIRECTS_YOU_TO_PAYMENT_PAGE', $siteLangId); ?></p>
    <button type="submit" class="btn btn-brand m-2">
    <?php echo Labels::getLabel('LBL_PAY', $langId) ?>
    </button>
    </div>
</form>