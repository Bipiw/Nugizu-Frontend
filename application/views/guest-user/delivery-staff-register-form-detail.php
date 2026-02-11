<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$frm->setFormTagAttribute('class', 'form form-normal');

$frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
$frm->developerTags['fld_default_col'] = 12;
// $frm->setFormTagAttribute('action', CommonHelper::generateUrl('GuestUser', 'delivery-staff-register'));
$frm->setFormTagAttribute('onsubmit', 'registerDeliveryStaff(this); return(false);');
$fld = $frm->getField('user_documents_upload[]');
$fld->setFieldTagAttribute('class', 'document_upload documentUploadJs');
$fld->requirements()->setRequired();
$fld->developerTags['col'] = 5;

$phoneFld = $frm->getField('user_phone');
$phoneFld->setFieldTagAttribute('id', 'user_phone');

$fld = $frm->getField('btn_submit');
$fld->setFieldTagAttribute('class', 'btn btn-brand btn-block submitBtnJs');

$countryFld = $frm->getField('user_country_id');
$countryFld->setFieldTagAttribute('id', 'user_country_id');
$countryFld->setFieldTagAttribute('onChange', 'getCountryStates(this.value, 0,\'#user_state_id\')');

$stateFld = $frm->getField('user_state_id');
$stateFld->setFieldTagAttribute('id', 'user_state_id');

$stateFld = $frm->getField('user_dob');
$stateFld->setFieldTagAttribute('class', 'calendar fldDateJs');


$dlvZipCode = $frm->getField('user_dlv_zip_codes');
if (null != $dlvZipCode) {
    $dlvZipCode->setFieldTagAttribute('class', 'tagifyJs');
    $dlvZipCode->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_DELIVERY_POSTAL_CODES'));
}
?>

<?php echo $frm->getFormTag(); ?>
<?php
if (null != $frm->getField('g-recaptcha-response')) {
    echo $frm->getFieldHTML('g-recaptcha-response');
}
?>
<div class="row gx-2">
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_name')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_name'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_username')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_username'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if (0 == $signUpWithPhone) { ?>
    <div class="row gx-2 ">
        <div class="col-md-12">
            <div class="field-set">
                <div class="caption-wraper"><label
                        class="form-label"><?php echo $frm->getField('user_email')->getCaption(); ?></label>
                    <span class="spn_must_field">*</span>
                </div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <?php echo $frm->getFieldHtml('user_email'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="row gx-2">
    <div class="col-md-5">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_dob')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_dob'); ?>
                </div>
                <span class="form-text text-muted">
                    <?php
                    echo CommonHelper::replaceStringData(Labels::getLabel('LBL_MUST_BE_OLDER_THAN_{YEARS}_YEARS.', $siteLangId), ['{YEARS}' => User::MIN_AGE_FOR_DELIVERY_STAFF_REGISTRATION]);
                    ?>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_phone')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_phone'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if (0 == $signUpWithPhone) { ?>
    <div class="row gx-2">
        <div class="col-md-6">
            <div class="field-set">
                <div class="caption-wraper"><label
                        class="form-label"><?php echo $frm->getField('user_password')->getCaption(); ?></label>
                    <span class="spn_must_field">*</span>
                </div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <?php echo $frm->getFieldHtml('user_password'); ?>
                    </div>
                    <span class="form-text text-muted">
                        <?php echo sprintf(Labels::getLabel('LBL_Example_password', $siteLangId), 'User@1234') ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="field-set">
                <div class="caption-wraper">
                    <label class="form-label">
                        <?php echo $frm->getField('password1')->getCaption(); ?>
                        <i title="<?php echo Labels::getLabel('LBL_LEADING_AND_TRAILING_SPACES_ARE_NOT_ALLOWED_&_WILL_BE_REMOVED_AUTOMATICALLY.', $siteLangId); ?>"
                            data-bs-toggle="tooltip">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor"
                                class="bi bi-info-circle-fill" viewBox="0 0 16 16">
                                <path
                                    d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2" />
                            </svg>
                        </i>
                    </label>
                    <span class="spn_must_field">*</span>
                </div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <?php echo $frm->getFieldHtml('password1'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="row gx-2">
    <div class="col-md-12">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_address1')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover"><?php echo $frm->getFieldHtml('user_address1'); ?></div>
            </div>
        </div>
    </div>
</div>
<div class="row gx-2">
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_country_id')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_country_id'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_state_id')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_state_id'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row gx-2">
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_city')->getCaption(); ?></label></div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_city'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_zip')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <?php echo $frm->getFieldHtml('user_zip'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (null != $dlvZipCode) { ?>
    <div class="row gx-2">
        <div class="col-md-12">
            <div class="field-set">
                <div class="caption-wraper"><label
                        class="form-label"><?php echo $frm->getField('user_dlv_zip_codes')->getCaption(); ?></label></div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <?php echo $frm->getFieldHtml('user_dlv_zip_codes'); ?>
                    </div>
                    <span class="form-text text-muted">
                        <?php echo Labels::getLabel('LBL_NOTE:_DESIRED_DELIVERY_POSTAL_CODES.', $siteLangId); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="row">
    <div class="col-md-12">
        <div class="field-set">
            <div class="caption-wraper"><label
                    class="form-label"><?php echo $frm->getField('user_documents_upload[]')->getCaption(); ?></label>
                <span class="spn_must_field">*</span>
            </div>
            <div class="field-wraper">
                <div class="field_cover input-group" id="first_document">
                    <?php echo $frm->getFieldHtml('user_documents_upload[]'); ?>
                    <?php echo $frm->getFieldHtml('add_remove_document'); ?>
                </div>
                <span class="form-text text-muted">
                    <?php echo Labels::getLabel('LBL_NOTE:_UPLOAD_YOUR_VEHICLE_REGISTRATION_AND_DRIVING_LICENSE.', $siteLangId); ?>
                </span>
            </div>
        </div>
    </div>
</div>
<div class="row gx-2">
    <div class="col-md-12">
        <div class="form-group">
            <label class="checkbox">
                <?php
                $fld = $frm->getFieldHTML('agree');
                $fld = str_replace("<label >", "", $fld);
                $fld = str_replace("</label>", "", $fld);
                echo $fld;
                ?>

                <?php
                $terms = Labels::getLabel('LBL_Terms_Conditions', $siteLangId);
                if ($cpageId > 0) {
                    $terms = "<a target='_blank' href='" . CommonHelper::generateUrl('Cms', 'view', array($cpageId)) . "'>" . Labels::getLabel('LBL_Terms_Conditions', $siteLangId) . '</a>';
                }
                echo sprintf(
                    Labels::getLabel('LBL_I_agree_to_the_terms_conditions', $siteLangId),
                    $terms
                ) ?>
            </label>
        </div>
        <div>
            <?php
            if (!empty(FatApp::getAction()) && (FatApp::getAction() != 'deliveryStaffRegistrationForm' && FatApp::getAction() != 'deliveryStaffRegister')) {
            ?>
                <?php if ($frm->getField('user_newsletter_signup')) { ?>

                    <label class="checkbox">
                        <?php
                        $fld = $frm->getFieldHTML('user_newsletter_signup');
                        $fld = str_replace("<label >", "", $fld);
                        $fld = str_replace("</label>", "", $fld);
                        echo $fld;
                        ?>

                    </label>
            <?php }
            }
            if ($frm->getField('isCheckOutPage')) {
                echo $frm->getFieldHTML('isCheckOutPage');
            } ?>
        </div>
    </div>
</div>
<div class="row gx-2">
    <div class="col-md-12">
        <div class="field-set">
            <div class="field-wraper">
                <div class="field_cover">
                    <?php
                    echo $frm->getFieldHTML('user_id'), $frm->getFieldHTML('btn_submit');
                    if (isset($signUpWithPhone) && 1 == $signUpWithPhone) {
                        echo $frm->getFieldHTML('signUpWithPhone');
                    }
                    /* echo $frm->getFieldHtml('fatpostsectkn'); */
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
echo $frm->getFieldHtml('user_delivery_lat');
echo $frm->getFieldHtml('user_delivery_lng');
echo '</form>' . $frm->getExternalJS(); ?>


<div class="map-end-foot">
    <h6><?php echo Labels::getLabel('LBL_ALREADY_HAVE_AN_ACCOUNT?', $siteLangId); ?></h6>
    <div class="more-links">
        <?php if (isset($signUpWithPhone) && true === $canSignUpWithPhone) {
            if (0 == $signUpWithPhone) { ?>
                <a class="link-underline otp-link" href="javascript:void(0)" onClick="signUpWithPhone()">
                    <?php echo Labels::getLabel('LBL_USE_PHONE_NUMBER_INSTEAD_?', $siteLangId); ?>
                </a>
            <?php } else { ?>
                <a class="link-underline otp-link" href="javascript:void(0)" onClick="signUpWithEmail()">
                    <?php echo Labels::getLabel('LBL_USE_EMAIL_INSTEAD_?', $siteLangId); ?>
                </a>
            <?php } ?>
        <?php } ?>

        <a class="link-underline loginRegBtn--js"
            href="<?php echo UrlHelper::generateUrl('GuestUser', 'LoginForm'); ?>">
            <?php echo Labels::getLabel('LBL_SIGN_IN_NOW', $siteLangId); ?>
        </a>
    </div>
</div>

<?php
$siteKey = FatApp::getConfig('CONF_RECAPTCHA_SITEKEY', FatUtility::VAR_STRING, '');
$secretKey = FatApp::getConfig('CONF_RECAPTCHA_SECRETKEY', FatUtility::VAR_STRING, '');
if (!empty($siteKey) && !empty($secretKey)) { ?>
    <script defer src='https://www.google.com/recaptcha/api.js?onload=googleCaptcha&render=<?php echo $siteKey; ?>'>
    </script>
<?php } ?>
<script>
    <?php if (null != $dlvZipCode) { ?>
        getItem = function(e) {
            e.stopPropagation();
            var keyword = e.detail.value;
            fcom.ajax(fcom.makeUrl('GuestUser', 'getZipCode'), {
                keyword: keyword
            }, function(t) {
                e.detail.tagify.settings.whitelist = JSON.parse(t);
                e.detail.tagify.loading(false).dropdown.show.call(tagify, keyword);
            });
        }

        bindTagify = function() {
            var input = document.querySelectorAll('.tagifyJs');
            input.forEach(function(element) {
                tagify = new Tagify(element, {
                    enforceWhitelist: true,
                    whitelist: [],
                    dropdown: {
                        position: 'input',
                        enabled: 0 // show suggestions dropdown after 1 typed character
                    }
                }).on('input', getItem).on('focus', getItem);
            });
        };

        bindTagify();
    <?php } ?>
</script>