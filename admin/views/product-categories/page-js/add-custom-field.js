(function () {
	var dv = "#listing";
	
	catCustomFieldForm = function (catId) {
		fcom.ajax(fcom.makeUrl('ProductCategories', 'getAttributes'), {'catId':catId}, function (t) {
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
            if (t.skipLangTab) {
                catCustomFieldForm(catId);
            } else {
                attrLangForm(t.attr_id);
            }
            
            fcom.closeProcessing();
        });
    };

    editAttr = function (attrId) {
        var data = 'prodCategoryId=' + catId + '&attrId=' + attrId;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attr-form', []), data, function (res) {
            fcom.closeProcessing();
            $('#attr_form').html(res);
            $('#attr_form').animate({
                scrollTop: $("#attr_form").offset().top
            }, 2000);
        });
    };
    
    deleteAttr = function (attrId) {
        var data = 'attrId=' + attrId + '&status=0';
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'changeAttrStatus'), data, function (res) {
            catCustomFieldForm(catId);
        });
    };

    attrLangForm = function (attrId, langId=0, autoFillLangData = 0) {
        var data = 'attrId=' + attrId + '&langId='+langId;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attrLangForm', [autoFillLangData]), data, function (res) {
            $('#attr_form').html(res);
            fcom.closeProcessing();
        });
    }

    setupAttrLang = function(frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'setupattrLang'), data, function (t) {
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
    $(this).find("#fields-"+id).slideToggle();
});

