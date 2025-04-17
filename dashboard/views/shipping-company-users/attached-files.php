<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
if (count($attachedFiles) > 0) { ?>
    <div class="row">
        <div class="col-md-12">
            <div class="field-set">
                <ul class="uploaded-media uploaded-media-vertical">
                    <?php
                    $i = 0;
                    foreach ($attachedFiles as $val) {
                        $i++;
                        ?>
                        <li class="uploaded-media-item file_<?php echo $i; ?>">
                            <div class="uploaded-file">
                                <span class="uploaded-file-title">
                                    <?php echo $val['afile_name']; ?>
                                </span>
                                <a class="uploaded-file-download"
                                    href='<?php echo UrlHelper::generateUrl('ShippingCompanyUsers', 'downloadAttachment', array($val['afile_id'])); ?>'>
                                    <svg class="svg" width="18" height="18">
                                        <use
                                            xlink:href=" <?php echo CONF_WEBROOT_URL ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#download">
                                        </use>
                                    </svg>
                                </a>
                                <a class="btn-close text-reset file-remove" href="javascript:void(0)"
                                    onclick="removeAttachment('<?php echo $val['afile_id']; ?>', '<?php echo $i; ?>')">
                                </a>

                            </div>
                        </li>
                    <?php }
                    ?>
                </ul>
            </div>
        </div>
    </div>
<?php } ?>