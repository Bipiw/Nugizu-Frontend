(function () {
    saveSettings = function (frm) {
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'saveSettings'), data, function () {
            initMap($('#lat').val(), $('#lng').val());
        });
    };
})();