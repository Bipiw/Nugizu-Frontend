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
                                <a class="uploaded-file-title"
                                    href='<?php echo UrlHelper::generateUrl('ShippingCompanyUsers', 'downloadAttachment', array($val['afile_id'])); ?>'>
                                    <?php echo $val['afile_name']; ?>
                                </a>
                                <button class="btn-close text-reset file-remove" type="button"
                                    onclick="removeAttachment('<?php echo $val['afile_id']; ?>', '<?php echo $i; ?>')">
                                </button>

                            </div>
                        </li>
                    <?php }
                    ?>
                </ul>
            </div>
        </div>
    </div>
<?php } ?>