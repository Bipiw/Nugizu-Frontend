<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($imageFrm);
$imageFrm->setFormTagAttribute('class', 'modal-body form');
$imageFrm->setFormTagAttribute('id', 'slideMediaFormJs');
$imageFrm->setFormTagAttribute('data-callback', 'mediaForm(' . $recordId . ')');

$fld = $imageFrm->getField('slide_screen');
if (2 > $languageCount) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$imageLangFld = $imageFrm->getField('lang_id');
$imageLangFld->developerTags['colWidthValues'] = [null, '6', null, null];
$imageLangFld->addFieldTagAttribute('id', 'imageLanguageJs');

$screenFld = $imageFrm->getField('slide_screen');
$screenFld->addFieldTagAttribute('id', 'slideScreenJs');

$isVideoAttachment = AttachedFile::FILE_ATTACHMENT_TYPE_VIDEO == $image['afile_attachment_type'];

$fld = $imageFrm->getField('input_keyword');
if (null != $fld) {
    $aiBtnLabel = Labels::getLabel('LBL_GENERATE_IMAGE', $siteLangId);
    $onClickAction = 'generateAiImage(this)';
    $fld->htmlAfterField = $this->includeTemplate('_partial/ai-generate-img-button.php', ['aiBtnLabel' => $aiBtnLabel, 'siteLangId' => $siteLangId, 'onClickAction' => $onClickAction], false, true);
}

$fld = $imageFrm->getField('afile_video_attachment');
if ($fld) {
    $fld->addFieldTagAttribute('accept', 'video/mp4,video/webm');

    if (0 < $image['afile_id'] && $isVideoAttachment) {
        $href = UrlHelper::getStaticImageUrl($image['afile_physical_path']);
        if ($href) {

            $fld->htmlAfterField = '
            <div class="row">
        <div class="col-md-12">
            <div class="field-set">
                <ul class="uploaded-media uploaded-media-vertical">
                        <li class="uploaded-media-item">
                            <div class="uploaded-file">
                                <span class="uploaded-file-title">
                                    ' . $image['afile_name'] . '
                                </span>
                                <a class="media-type" href="' . $href . '" data-featherlight="iframe" data-featherlight-iframe-allowfullscreen="true" data-featherlight-iframe-width="1000" data-featherlight-iframe-height="666"><svg class="svg" width="18" height="18">
                                            <use
                                                xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#view">
                                            </use>
                                        </svg>
                                </a>
                            </div>
                        </li>
                    <?php }
                    ?>
                </ul>
            </div>
        </div>
    </div>';
        }
    }
}

$hasAttachment = (!empty($image) && isset($image['afile_id']) && 0 < $image['afile_id']);

$fld = $imageFrm->getField('afile_attachment_type');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld->addFieldTagAttribute('class', 'fieldsVisibilityJs slideAttachmentTypeJs');

if ($hasAttachment) {
    $fld->addFieldTagAttribute('disabled', 'disabled');
}

$imgArr = [];
$imageRecordId = $image['afile_record_id'];
if ($hasAttachment) {
    $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at']);
    $imageSlideDimensions = ImageDimension::getData(ImageDimension::TYPE_SLIDE, ImageDimension::VIEW_THUMB);
    $imgArr = [
        'url' => UrlHelper::getCachedUrl(
            UrlHelper::generateFileUrl(
                'Image',
                ($isVideoAttachment) ? 'SlideThumbnail' : 'Slide',
                array(
                    $recordId,
                    $image['afile_screen'],
                    $image['afile_lang_id'],
                    ImageDimension::VIEW_THUMB,
                    false
                ),
                CONF_WEBROOT_FRONT_URL
            ) . $uploadedTime,
            CONF_IMG_CACHE_TIME,
            '.jpg'
        ),
        'name' => $image['afile_name'],
        'afile_id' => $image['afile_id'],
        'data-aspect-ratio' => $imageSlideDimensions[ImageDimension::VIEW_THUMB]['aspectRatio'],
    ];
}

$slideImage = $imageFrm->getField('slide_image');
$slideImage->setWrapperAttribute('class', 'slideImageSectionJs');
$slideImage->value = '<span id="imageListingJs"></span>';
$slideImage->value = "<span id='imageListingJs'>" . HtmlHelper::getfileInputHtml(
    [
        'onChange' => 'uploadSlideImage(this)',
        'accept' => 'image/*',
        'data-name' => Labels::getLabel("FRM_SLIDE_IMAGE", $siteLangId)
    ],
    $siteLangId,
    ($canEdit ? 'deleteMedia(' . $recordId . ',' . $image['afile_id'] . ',' . $image['afile_type'] . ',' . $image['afile_lang_id'] . ',' . $image['afile_screen'] . ')' : ''),
    ($canEdit ? 'editDropZoneImages(this)' : ''),
    $imgArr,
    'mt-3 dropzone-custom dropzoneContainerJs',
    ($isVideoAttachment) ? Labels::getLabel('LBL_VIDEO_THUMBNAIL', $siteLangId) : Labels::getLabel('LBL_THUMBNAIL_IMAGE', $siteLangId),
    ($isVideoAttachment)
) . "</span>";

$slideImage->htmlAfterField = '<span class="form-text text-muted prefDimensionsJs">' . sprintf(Labels::getLabel('LBL_Preferred_Dimensions_%s', $siteLangId), $slideDimensions[ImageDimension::VIEW_DESKTOP]['width'] .
    " x " . $slideDimensions[ImageDimension::VIEW_DESKTOP]['height']) . '</span>';

$fld = $imageFrm->getField('afile_video_attachment');
if ($fld) {
    $fld = $slideImage->htmlBeforeField = '<span class="form-text text-muted">' . Labels::getLabel('LBL_PLEASE_ADD_VIDEO_POSTER_TO_UPLOAD_VIDEO_FILE', $siteLangId) . '</span>';
}

/* Image Form */

$otherButtons = [
    [
        'attr' => [
            'href' => 'javascript:void(0)',
            'onclick' => 'mediaForm(' . $recordId . ', "modal-dialog-vertical-md")',
            'title' => Labels::getLabel('LBL_MEDIA', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_MEDIA', $siteLangId),
        'isActive' => true
    ]
];
$langTabDialogClass = "modal-dialog-vertical-md";
$generalTabDialogClass = "modal-dialog-vertical-md";

$formTitle = Labels::getLabel('LBL_SLIDE_SETUP', $siteLangId); ?>

<?php require_once(CONF_THEME_PATH . '_partial/listing/form-head.php'); ?>
<div class="form-edit-body loaderContainerJs">
    <?php echo $imageFrm->getFormHtml(); ?>
</div>
</div>


<script>
    var minWidthBaneerEle = $('#<?php echo $imageFrm->getFormTagAttribute('id'); ?> input[name=min_width]');
    var minHeightBaneerEle = $('#<?php echo $imageFrm->getFormTagAttribute('id'); ?> input[name=min_height]');

    $(minWidthBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_DESKTOP]['width']; ?>');
    $(minHeightBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_DESKTOP]['height']; ?>');


    $(document).on('change', '#slideScreenJs', function() {
        var screenDesktop = <?php echo applicationConstants::SCREEN_DESKTOP ?>;
        var screenIpad = <?php echo applicationConstants::SCREEN_IPAD ?>;

        if ($(this).val() == screenDesktop) {
            $('.prefDimensionsJs').html((langLbl.preferredDimensions).replace(/%s/g, '<?php echo $slideDimensions[ImageDimension::VIEW_DESKTOP]['width'] .
                                                                                            " x " . $slideDimensions[ImageDimension::VIEW_DESKTOP]['height']; ?>'));
            $(minWidthBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_DESKTOP]['width']; ?>');
            $(minHeightBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_DESKTOP]['height']; ?>');

        } else if ($(this).val() == screenIpad) {
            $('.prefDimensionsJs').html((langLbl.preferredDimensions).replace(/%s/g, '<?php echo $slideDimensions[ImageDimension::VIEW_TABLET]['width'] .
                                                                                            " x " . $slideDimensions[ImageDimension::VIEW_TABLET]['height']; ?>'));
            $(minWidthBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_TABLET]['width']; ?>');
            $(minHeightBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_TABLET]['height']; ?>');

        } else {
            $('.prefDimensionsJs').html((langLbl.preferredDimensions).replace(/%s/g, '<?php echo $slideDimensions[ImageDimension::VIEW_MOBILE]['width'] .
                                                                                            " x " . $slideDimensions[ImageDimension::VIEW_MOBILE]['height']; ?>'));
            $(minWidthBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_MOBILE]['width']; ?>');
            $(minHeightBaneerEle).val('<?php echo $slideDimensions[ImageDimension::VIEW_MOBILE]['height']; ?>');

        }

        let slideScreen = $(this).val();
        let recordId = $(this).closest("form").find('input[name="slide_id"]').val();
        let langId = $("#imageLanguageJs").val();
        loadImages(recordId, '<?php echo ImageDimension::VIEW_THUMB; ?>', slideScreen, langId);
    });
</script>