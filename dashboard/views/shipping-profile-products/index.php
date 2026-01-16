<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($frm);
$frm->developerTags['fieldWrapperRowExtraClassDefault'] = '';
$frm->setFormTagAttribute('class', 'form');
$frm->setFormTagAttribute('onsubmit', 'searchProducts(' . $profileId . ',this); return(false);');
$proFld = $frm->getField("keyword");
$proFld->developerTags['noCaptionTag'] = true;
$proFld->addFieldTagAttribute('placeholder', Labels::getLabel('LBL_Search_Product...', $siteLangId));
$proFld->addFieldTagAttribute('autocomplete', 'off')

?>
<div class="card-head">
    <div class="card-head-label">
        <h5 class="card-title">
            <?php echo Labels::getLabel('LBL_Products', $siteLangId); ?>
        </h5>
    </div>
    <div class="action">
        <?php if ($canEdit) { ?>
            <a class="btn btn-outline-gray btn-icon " href="javascript:void(0);" onclick="profileProductForm(<?php echo $profileId; ?>)" title="<?php echo Labels::getLabel('LBL_ADD_PRODUCTS', $siteLangId); ?>">
                <svg class="svg btn-icon-start" width="18" height="18">
                    <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#add">
                    </use>
                </svg><?php echo Labels::getLabel('LBL_ADD', $siteLangId); ?>
            </a>
        <?php } ?>
    </div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo $frm->getFormHtml(); ?>
            </form>
        </div>
    </div>
    <div id="product-listing--js" class="mt-4"></div>
</div>