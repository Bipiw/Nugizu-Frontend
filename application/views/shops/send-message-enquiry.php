<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<?php
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onSubmit', 'setUpSendMessage(this); return false;');
$fromFld = $frm->getField('send_message_from');
$toFld = $frm->getField('send_message_to');

$btnFld = $frm->getField('btn_submit');
$btnFld->addFieldTagAttribute('class', 'btn btn-brand btn-wide');

$fromFldHtml = new HtmlElement('div', array('class' => 'field-set'));
$fromFldCaptionWrapper = $fromFldHtml->appendElement('div', array('class' => 'caption-wraper'));
$fromFldCaptionWrapper->appendElement('label', array('class' => 'form-label'), Labels::getLabel('LBL_From', $siteLangId));

$fromFldFieldWrapper = $fromFldHtml->appendElement('div', array('class' => 'field-wraper'));
$fromFldData = $loggedUserData['credential_username'] . ' (<em>' . $loggedUserData['user_name'] . '</em>)';
$fromFldData .= '<br/><span class="form-text text-muted">' . Labels::getLabel('LBL_Contact_info_not_shared', $siteLangId) . '</span>';
$fromFldFieldWrapper->appendElement('div', array('class' => 'field_cover'), $fromFldData, true);

$fromFld->value = $fromFldHtml->getHtml();

$toFldHtml = new HtmlElement('div', array('class' => 'field-set'));
$toFldCaptionWrapper = $toFldHtml->appendElement('div', array('class' => 'caption-wraper'));
$toFldCaptionWrapper->appendElement('label', array('class' => 'form-label'), Labels::getLabel('LBL_To', $siteLangId));

$toFldFieldWrapper = $toFldHtml->appendElement('div', array('class' => 'field-wraper'));
$toFldFieldWrapper->appendElement('div', array('class' => 'field_cover'), $shop['shop_owner_name'] . ' (<em>' . $shop['shop_name'] . '</em>)', true);

$toFld->value = $toFldHtml->getHtml();
$uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
$imgSrc = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId), CONF_WEBROOT_FRONTEND) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
$url = UrlHelper::generateUrl('products', 'view', array($product['selprod_id']));
?>
<button type="button" class="btn-close btn-close-end ykmodalJs" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="contact-seller custom-modal">
    <header class="contact-seller-head">
        <h4 class="title"><?php echo Labels::getLabel('LBL_PRODUCT_INQUIRY') ?></h4>
        <p class="desc"><?php echo Labels::getLabel('LBL_CONTACT_THE_SELLER_DIRECTLY_ABOUT_THIS_PRODUCT') ?></p>
    </header>
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="product-profile mb-4">
                <div class="product-profile-thumbnail">
                    <a class="" href="<?php echo $url ?>">
                        <img src="<?php echo $imgSrc ?>" data-aspect-ratio="1:1"
                            title="<?php echo $product['selprod_title'] ?>">
                    </a>
                </div>
                <div class="product-profile-data">
                    <a class="title" href="<?php echo $url ?>">
                        <?php echo $product['selprod_title'] ?> </a>
                    <div class="product-profile-category">
                        <?php echo $product['prodcat_name'] ?> </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="section-body">
                    <div class=""><?php echo $frm->getFormHtml(); ?> </div>
                </div>
            </div>
        </div>
    </div>
</div>