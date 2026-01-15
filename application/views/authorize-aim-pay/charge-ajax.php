<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<form method="post"
    action="https://<?= FatApp::getConfig('CONF_TRANSACTION_MODE') ? 'accept' : 'test' ?>.authorize.net/payment/payment">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token) ?>">
    <button type="submit" class="btn btn-brand">
    <?php echo Labels::getLabel('LBL_PAY', $langId) ?>
    </button>
</form>