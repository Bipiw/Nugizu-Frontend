(function () {

    catCustomFieldForm = function (catId) {
        fcom.ajax(fcom.makeUrl('ProductCategories', 'getAttributes', [catId]), [], function (t) {
            fcom.closeProcessing();
            $.ykmodal(t, '', 'modal-dialog-vertical-md');
            fcom.removeLoader();
        });
    };

    setupAttr = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'setupAttr'), data, function (t) {
            if (t.skipLangTab || t.lang_id == 0) {
                catCustomFieldForm(catId);
            } else {
                attrLangForm(t.prodCatId, t.attr_id);
            }

            fcom.closeProcessing();
        });
    };

    editAttr = function (prodCategoryId, attrId) {
        attrId = parseInt(attrId) || 0;
        prodCategoryId = parseInt(prodCategoryId) || 0;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attr-form', [prodCategoryId, attrId]), [], function (res) {
            fcom.closeProcessing();
            $.ykmodal(res, '', 'modal-dialog-vertical-md');
            fcom.removeLoader();
        });
    };

    deleteAttr = function (attrId) {
        var data = 'attrId=' + attrId + '&status=0';
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'changeAttrStatus'), data, function () {
            catCustomFieldForm(catId);
        });
    };

    attrLangForm = function (prodCatId, attrId, langId = 0, autoFillLangData = 0) {
        var data = 'attrId=' + attrId + '&langId=' + langId + '&prodCatId=' + prodCatId;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attrLangForm', [autoFillLangData]), data, function (res) {
            $.ykmodal(res, '', 'modal-dialog-vertical-md');
            fcom.closeProcessing();
        });
    }

    setupAttrLang = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'setupattrLang'), data, function () {
            catCustomFieldForm(catId);
            fcom.closeProcessing();
        });
    }

})();

$(document).on('change', '#attr-type-js', function () {
    var selOption = $('#attr-type-js').val();
    if (selOption == 3 || selOption == 5) {
        $('.attr-options-js').show();
        $('.display-in-filter-field-js').show();
    } else {
        $('.attr-options-js').hide();
        $('.display-in-filter-field-js').hide();
    }

});

$(document).on("click", ".accordianheader", function () {
    const id = $(this).data('id');
    $(this).find("#fields-" + id).slideToggle();
});

