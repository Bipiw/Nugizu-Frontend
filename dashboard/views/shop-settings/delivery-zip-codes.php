<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card-head border-0 py-4">
    <div class="card-head-label">
        <h5 class="card-title"><?php echo Labels::getLabel('LBL_DELIVERY_ZIP_CODES', $siteLangId); ?></h5>
        <p class="form-text text-muted"><?php echo Labels::getLabel('LBL_PLEASE_ENTER_ZIP_CODES', $siteLangId); ?></p>
    </div>
</div>
<div class="card-body">
    <input type="text" class="form-control tagifyJs" placeholder="<?php echo Labels::getLabel('LBL_TYPE_TO_SEARCH_ZIP_CODE', $siteLangId); ?>" value='<?php echo json_encode($zipCodes); ?>'>
</div>

<script>
    /* Bind Tagify */
    bindZipCode = function(e) {
        if ('undefined' == typeof e.detail.data.id) {
            fcom.ajax(fcom.makeUrl('ShopSettings', "bindZipCode"), 'zip_code=' + e.detail.data.value, function(t) {}, { fOutMode: 'json' });
        }
    }

    removeZipCode = function(e) {
        fcom.ajax(fcom.makeUrl('ShopSettings', 'removeZipCode'), 'zip_code=' + e.detail.data.value, function(t) {}, { fOutMode: 'json' });
    }

    bindTagify = function() {
        new Tagify(document.querySelector('.tagifyJs')).on('add', bindZipCode).on('remove', removeZipCode);
    };

    bindTagify();
</script>