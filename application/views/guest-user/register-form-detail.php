<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php require_once(CONF_THEME_PATH . 'guest-user/_partial/logo-section.php'); ?>
<div class="form-sign-body">
    <div class="card-sign">
        <div class="card-sign_head">
            <h2 class="title">
                <?php echo Labels::getLabel('LBL_CREATE_YOUR_SITE_ACCOUNT', $siteLangId); ?>
            </h2>
        </div>
        <div class="card-sign_body">
            <?php $this->includeTemplate('guest-user/registerationFormTemplate.php', $registerdata, false); ?>
        </div>
        <div class="card-sign_foot">
            <h6><?php echo Labels::getLabel('LBL_ALREADY_HAVE_AN_ACCOUNT?', $siteLangId); ?></h6>
            <div class="more-links">
                <?php if (isset($registerdata['signUpWithPhone']) && true === $smsPluginStatus) {
                    if (0 == $registerdata['signUpWithPhone']) { ?>
                        <a class="link-underline otp-link" href="javaScript:void(0)" onClick="signUpWithPhone()"><?php echo Labels::getLabel('LBL_USE_PHONE_NUMBER_INSTEAD_?', $siteLangId); ?></a>
                    <?php } else { ?>
                        <a class="link-underline otp-link" href="javaScript:void(0)" onClick="signUpWithEmail()"><?php echo Labels::getLabel('LBL_USE_EMAIL_INSTEAD_?', $siteLangId); ?></a>
                    <?php } ?>
                <?php } ?>

                <a class="link-underline loginRegBtn--js" href="<?php echo UrlHelper::generateUrl('GuestUser', 'LoginForm'); ?>">
                    <?php echo Labels::getLabel('LBL_SIGN_IN_NOW', $siteLangId); ?>
                </a>
            </div>
        </div>
    </div>
</div>