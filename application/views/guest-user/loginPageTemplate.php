<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$showSignUpLink = isset($showSignUpLink) ? $showSignUpLink : true;
$onSubmitFunctionName = isset($onSubmitFunctionName) ? $onSubmitFunctionName : 'defaultSetUpLogin';

$signinpopup = $signinpopup ?? 0;
$formClass = 0 < $signinpopup ? 'loginpopup--js' : '';

$loginFrm->setFormTagAttribute('class', 'form form-login form-otp ' . $formClass);
$loginFrm->setFormTagAttribute('id', 'formLoginPage');
$loginFrm->setValidatorJsObjectName('loginFormObj');

$loginFrm->setFormTagAttribute('action', UrlHelper::generateUrl('GuestUser', 'login', [], CONF_WEBROOT_FRONTEND));
$loginFrm->setFormTagAttribute('onsubmit', $onSubmitFunctionName . '(this, loginFormObj); return(false);');

$loginFrm->developerTags['fld_default_col'] = 12;
$loginFrm->developerTags['colClassPrefix'] = 'col-md-';

$fldSubmit = $loginFrm->getField('btn_submit');
$fldSubmit->addFieldTagAttribute('class', 'btn btn-secondary btn-block');

$signInWithPhone = $signInWithPhone ?? 0;
$signInWithEmail = $signInWithEmail ?? 0;
$canSendSms = $canSendSms ?? false;
?>
<div class="card-sign">
    <div class="card-sign_head">
        <h2 class="title">
            <?php echo Labels::getLabel('FRM_SIGN_IN', $siteLangId); ?>
        </h2>
    </div>
    <div class="card-sign_body">
        <?php
        $display = '';
        $fnc = (0 < $signInWithPhone) ? 'signInWithPhone(this, 0);' : 'showSignInForm()';

        if (((!empty($socialLoginApis) && 0 < count($socialLoginApis)) || 0 < $canSendSms)) {
            $socialDisplay = (0 < $signInWithPhone || 0 < $signInWithEmail) ? 'style="display: none;"' : '';
        ?>
            <div class="socialSigninJs" <?php echo $socialDisplay; ?>>
                <ul class="buttons-list">
                    <?php foreach ($socialLoginApis as $plugin) { ?>
                        <li class="buttons-list-item">
                            <a class="buttons-list-link" href="<?php echo UrlHelper::generateUrl($plugin['plugin_code']); ?>">
                                <span class="buttons-list-wrap"> <span class="buttons-list-icon">
                                        <svg class="svg" width="18" height="18">
                                            <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#<?php echo $plugin['plugin_code']; ?>">
                                            </use>
                                        </svg>
                                    </span>
                                    <?php echo $plugin['plugin_name']; ?>
                                </span>
                            </a>
                        </li>
                    <?php }
                    if (0 < $canSendSms) { ?>
                        <li class="buttons-list-item">
                            <a class="buttons-list-link" href="javascript:void(0);" onclick="signInWithPhone(this, 1);">
                                <span class="buttons-list-wrap"> <span class="buttons-list-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor">
                                            <path d="M0 0h24v24H0V0z" fill="none" />
                                            <path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z" />
                                        </svg>
                                    </span><?php echo Labels::getLabel('LBL_SIGN_IN_WITH_PHONE'); ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    <li class="buttons-list-item">
                        <a class="buttons-list-link" href="javascript:void(0);" onclick="<?php echo $fnc; ?>;">
                            <span class="buttons-list-wrap"> <span class="buttons-list-icon">
                                    <svg class="svg" width="42" height="42" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path fill="none" d="M0 0h24v24H0z"></path>
                                        <path
                                            d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM20 7.23792L12.0718 14.338L4 7.21594V19H20V7.23792ZM4.51146 5L12.0619 11.662L19.501 5H4.51146Z">
                                        </path>
                                    </svg>
                                </span>
                                <?php echo Labels::getLabel('LBL_SIGN_IN_WITH_EMAIL'); ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        <?php
            $display = (0 < $signInWithPhone || 0 < $signInWithEmail) ? '' : 'style="display: none;"';
        } ?>
        <div class="localSigninJs" <?php echo $display; ?>>
            <?php if (0 < $signInWithPhone) {
                include('login-with-phone.php');
            } else {
                include('login-with-email.php');
            } ?>
            <?php if (((!empty($socialLoginApis) && 0 < count($socialLoginApis)) || 0 < $canSendSms)) { ?>
                <div class="text-center">
                    <a href="javascript:void(0);" onclick="hideSignInForm()"
                        class="link-underline"><?php echo Labels::getLabel('LBL_ALL_SIGN_IN_OPTIONS'); ?></a>
                </div>
            <?php } ?>
            <?php echo $loginFrm->getExternalJS(); ?>
        </div>
    </div>
    <div class="card-sign_foot">
        <h6><?php echo Labels::getLabel('LBL_DON’T_HAVE_AN_ACCOUNT?', $siteLangId); ?></h6>
        <div class="more-links">
            <?php
            if (1 > $signInWithPhone) {
                echo $loginFrm->getFieldHtml('forgot');
            } ?>
            <?php if (0 < $signinpopup) { ?>
                <a class="link-underline" href="<?php echo UrlHelper::generateUrl('GuestUser', 'RegistrationForm'); ?>">
                    <?php echo sprintf(Labels::getLabel('LBL_REGISTER_NOW', $siteLangId), FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId)); ?>
                </a>
            <?php } else { ?>
                <a class="link-underline loginRegBtn--js"
                    href="<?php echo UrlHelper::generateUrl('GuestUser', 'RegistrationForm'); ?>">
                    <?php echo Labels::getLabel('LBL_REGISTER_NOW', $siteLangId); ?>
                </a>
            <?php } ?>
            <?php if (isset($includeGuestLogin) && 'true' == $includeGuestLogin) { ?>
                <a class="link-underline" href="javascript:void(0)" onclick="guestUserFrm()">
                    <?php echo sprintf(Labels::getLabel('LBL_GUEST_CHECKOUT?', $siteLangId), FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId)); ?></a>
            <?php } ?>
        </div>
    </div>
</div>