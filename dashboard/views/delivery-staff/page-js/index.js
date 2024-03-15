(function () {
    acceptedOrders = function () {
        redirectWithValues(fcom.makeUrl('DeliveryStaff', 'newOrders'), {'orders_type': 1});
    };
    
    outForDeliveryOrders = function () {
        redirectWithValues(fcom.makeUrl('DeliveryStaff', 'newOrders'), {'orders_type': 2});
    };
    
    deliveredOrders = function () {
        redirectWithValues(fcom.makeUrl('DeliveryStaff', 'orders'), {'status': 5});
    };
})();