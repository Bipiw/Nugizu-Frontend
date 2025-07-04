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

if (isset($product)) {
    $productFld = $frm->getField('about_product');
    $productFldHTML = new HtmlElement('div', array('class' => 'field-set'));
    $productFldCaptionWrapper = $productFldHTML->appendElement('div', array('class' => 'caption-wraper'));
    $productFldCaptionWrapper->appendElement('label', array('class' => 'form-label'), Labels::getLabel('LBL_About_Product', $siteLangId));

    $productFldFieldWrapper = $productFldHTML->appendElement('div', array('class' => 'field-wraper'));
    $productFldFieldWrapper->appendElement('div', array('class' => 'field_cover'), $product['selprod_title'], true);

    $productFld->value = $productFldHTML->getHtml();
}
?>
<div class="contact-seller custom-modal">
    <header class="contact-seller-head">
        <h4 class="title">Product Inquiry</h4>
        <p class="desc">Contact the seller directly about this product.</p>
    </header>
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="product-profile mb-4">
                <div class="product-profile-thumbnail">
                    <a class="" href="/grey-shoes-with-pink-white-soul-1">
                        <img src="/image/product/92/SMALL/263/0/1?t=1655294448" data-aspect-ratio="1:1"
                            title="Grey Shoes With Pink &amp; White Soul" alt="Grey Shoes With Pink &amp; White Soul">
                    </a>
                </div>
                <div class="product-profile-data">
                    <a class="title" href="/grey-shoes-with-pink-white-soul-1">
                        Grey Shoes With Pink &amp; White Soul | 8 </a>
                    <div class="product-profile-category">
                        campus </div>
                </div>
            </div>
            <form action="" class="form">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="form-label" for="">Full Name</label>
                            <input id="" data-field-caption="Subject" data-fatreq="{&quot;required&quot;:true}"
                                type="text" name="thread_subject" value="">

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="form-label" for="">Email Address</label>
                            <input id="" data-field-caption="Subject" data-fatreq="{&quot;required&quot;:true}"
                                type="text" name="thread_subject" value="">

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="form-label" for="">Phone Number (Optional)</label>
                            <input id="" data-field-caption="Subject" data-fatreq="{&quot;required&quot;:true}"
                                type="text" name="thread_subject" value="">

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="form-label" for="">Message </label>
                            <textarea id="" class="form-textarea"></textarea>

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <button class="btn btn-brand btn-wide" type="submit">Send Inquiry</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<section class="section" data-section="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <header class="section-head">
                    <h4>
                        <?php echo Labels::getLabel('LBL_Send_Message_to_shop_owner', $siteLangId); ?>
                    </h4>
                </header>
                <div class="section-body">
                    <div class=""><?php echo $frm->getFormHtml(); ?> </div>
                </div>
            </div>
        </div>
    </div>
</section>