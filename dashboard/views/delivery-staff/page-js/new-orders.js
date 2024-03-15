$(document).ready(function() {
    searchRecords(document.frmRecordSearch);
});

(function() {
    searchRecords = function(frm) {
        /*[ this block should be written before overriding html of 'form's parent div/element, otherwise it will through exception in ie due to form being removed from div */
        var data = fcom.frmData(frm);
        /*]*/

        if (0 < parseInt($('#ordersTypeJs').val())) {
            data += '&orders_type=' + $('#ordersTypeJs').val();
        }

        $("#ordersListing").prepend(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('DeliveryStaff', 'newOrderSearchListing'), data, function(res) {
            fcom.removeLoader();
            $("#ordersListing").html(res);
        });
    };


    goToSearchPage = function(page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmRecordSearchPaging;
        $(frm.page).val(page);
        searchRecords(frm);
    };

    clearSearch = function() {
        document.frmRecordSearch.reset();
        searchRecords(document.frmRecordSearch);
    };

})();