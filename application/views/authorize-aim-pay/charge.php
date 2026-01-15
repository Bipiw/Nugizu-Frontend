<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
?>
<form method="post"
    action="https://<?= FatApp::getConfig('CONF_TRANSACTION_MODE') ? 'accept' : 'test' ?>.authorize.net/payment/payment">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <button type="submit" class="btn btn-brand btn-wide">
        <?php echo Labels::getLabel('LBL_PAY', $langId) ?>
    </button>
</form>

<script>
    document.forms[0].submit();
</script>
<?php include(CONF_THEME_PATH . '_partial/footer-part/fonts.php'); ?>