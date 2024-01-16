var defaultController = controllerName;

$(document).ready(function () {
	searchRecords(document.frmRecordSearch);
});
(function () {
    var dv = '#shippingUserListing';

	searchRecords = function (frm) {
		/*[ this block should be written before overriding html of 'form's parent div/element, otherwise it will through exception in ie due to form being removed from div */
		var data = fcom.frmData(frm);
		/*]*/

		$(dv).prepend(fcom.getLoader());
		fcom.ajax(fcom.makeUrl('ShippingUsersFee', 'search'), data, function (res) {
            fcom.removeLoader();
			$(dv).html(res);
		});
	};

    reloadList = function () {
        searchRecords(document.frmRecordSearchPaging);
    };

    editRecord = function (recordId, displayInPopup = false, dialogClass = '') {
        if (false === checkControllerName()) {
            return false;
        }
        fcom.resetEditorInstance();
        data = "recordId=" + recordId;
        fcom.updateWithAjax(fcom.makeUrl(controllerName, "form"), data, function (t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, displayInPopup, dialogClass);
            fcom.removeLoader();
        });
    };

    addNew = function () {
        /* Uncheck all if checked. */
        $(".selectAllJs, .selectItemJs").prop("checked", false)

        fcom.updateWithAjax(fcom.makeUrl(controllerName, "form"), "", function (t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, false, 'modal-dialog-vertical');
            fcom.removeLoader();
        });
    };
    deleteRecord = function (recordId) {
        if (false === checkControllerName()) {
            return false;
        }

        if (!confirm(langLbl.confirmDelete)) {
            return;
        }
        data = "recordId=" + recordId;
        fcom.updateWithAjax(
            fcom.makeUrl(controllerName, "deleteRecord"),
            data,
            function (t) {
                fcom.displaySuccessMessage(t.msg);
                reloadList();
            }
        );
    };
    goToSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmShippingSearchPaging;
        $(frm.page).val(page);
        getTransactions(0, frm);
    }
    
    deleteSelected = function () {
        if (typeof $(".selectItem--js:checked").val() === "undefined") {
            fcom.displayErrorMessage(langLbl.atleastOneRecord);
            return false;
        }
        var agree = confirm(langLbl.confirmDelete);
        if (!agree) {
            return false;
        }
        var data = fcom.frmData(document.getElementById("frmSearchListing"));
        fcom.ajax(
            fcom.makeUrl(controllerName, "deleteSelected"),
            data,
            function (t) {
                var ans = $.parseJSON(t);
                if (ans.status == 1) {
                    fcom.displaySuccessMessage(ans.msg);
                    $(".formActionBtn-js").addClass("disabled");
                } else {
                    fcom.displayErrorMessage(ans.msg);
                }
                reloadList();
            }
        );
    };

    saveRecord = function (frm, callback = '') {
        if (false === checkControllerName()) {
            return false;
        }

        if (!$(frm).validate()) {
            return;
        }
        $.ykmodal(fcom.getLoader(), !$.ykmodal.isSideBarView());
        let onSubmitFn = $(frm).attr('onsubmit');
        $(frm).attr('onsubmit', 'return false;');
        isAjaxRunning = true;
        $("." + $.ykmodal.element + ' .submitBtnJs').attr('disabled', 'disabled');
        var data = fcom.frmData(frm);
        fcom.ajax(fcom.makeUrl(controllerName, 'setup'), data, function (res) {
            $("." + $.ykmodal.element + ' .submitBtnJs').removeClass('loading');
            fcom.removeLoader();
            var t = JSON.parse(res);
            if (t.status == 0) {
                fcom.displayErrorMessage(t.msg);
                return false;
            }
            fcom.displaySuccessMessage(t.msg);
            $.ykmodal.close();
            reloadList();

            controllerName = defaultController;
            return;
        });
    };

    getCurrentFrmLangId = function () {
        return $("#addProductfrm [name='lang_id']").val();
    };

})();

$(document).bind("close.ykmodal", function () {
    controllerName = defaultController;
    $.ykmodal.close();
});
$(document).on("hidden.bs.modal", "." + $.ykmodal.element, function () {
    controllerName = defaultController;
    $.ykmodal.close()
});

