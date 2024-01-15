var defaultController = controllerName;
(function () {
    goToSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmShippingSearchPaging;
        $(frm.page).val(page);
        getTransactions(0, frm);
    }

    setTranPageSize = function (pageSize) {
        var frm = document.frmShippingSearchPaging;
        $(frm).append("<input type='hidden' name='pageSize' value='" + pageSize + "' />");
        getTransactions(0, frm);
    };

    saveRecord = function (frm, callback = '') {
        if (false === checkControllerName()) {
            return false;
        }

        if (!$(frm).validate()) {
            return;
        }
        $.ykmodal(fcom.getLoader());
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
            reloadList();
            $.ykmodal.close();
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

