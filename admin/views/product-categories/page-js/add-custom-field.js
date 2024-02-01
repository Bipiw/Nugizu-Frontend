(function () {
	var dv = "#listing";
	
	catCustomFieldForm = function (catId) {
		fcom.ajax(fcom.makeUrl('ProductCategories', 'getAttributes'), {'catId':catId}, function (t) {
			fcom.closeProcessing();
			$.ykmodal(t);
			fcom.removeLoader();
			/* if (catId > 0) {
				categoryImages(catId, 'icon', 0);
				categoryImages(catId, 'banner', 1);
				categoryImages(catId, 'thumb', 0);
			} */
		});
	};

    setupAttr = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'setupAttr'), data, function (t) {
            attrLangForm(t.attr_id);
        });
    };

    editAttr = function (attrId) {
        var data = 'prodCategoryId=' + catId + '&attrId=' + attrId;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attr-form', []), data, function (res) {
            $('#attr_form').html(res);
            /* var offset = $('#header').outerHeight() + 100;
            $('html, body').animate({
                scrollTop: $(".custom-fields-form-js").offset().top - offset
            }, 100); */
        });
    };
    
    deleteAttr = function (attrId) {
        var catId = $("input[name='prodcat_id']").val();
        var data = 'attrId=' + attrId + '&status=0';
        fcom.updateWithAjax(fcom.makeUrl('Attributes', 'changeStatus'), data, function (res) {
            catCustomFieldForm(catId);
        });
    };

    attrLangForm = function (attrId) {
        var data = 'attrId=' + attrId;
        fcom.ajax(fcom.makeUrl('ProductCategories', 'attrLangForm'), data, function (res) {
            //var catId = $("input[name='attr_prodcat_id']").val();
            //catCustomFieldForm(catId);

            $('#attr_form').html(res);
           /*  var offset = $('#header').outerHeight() + 100;
            $('html, body').animate({
                scrollTop: $(".custom-fields-form-js").offset().top - offset
            }, 100); */
        });
    }

    setupAttrLang = function(frm) {
        //if (!$(frm).validate())
            //return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('ProductCategories', 'setupattrLang'), data, function (t) {
            //var catId = $("input[name='attr_prodcat_id']").val();
            catCustomFieldForm(catId);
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

