(function () {
    addNew = function () {
        fcom.updateWithAjax(fcom.makeUrl(controllerName, "form"), "", function (t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, false, 'modal-dialog-vertical-md');
            fcom.removeLoader();
        });
    }

    setup = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('deliverySlots', 'setup'), data, function (t) {
            $.ykmodal.close();
            searchRecords();
        });
    };

})();
