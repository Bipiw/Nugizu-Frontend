<?php

class OrderShop extends MyAppModel
{
    public const DB_TBL = 'tbl_order_shops';
    public const DB_TBL_PREFIX = 'os_';

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
    }

    public static function getSearchObject()
    {
        return new SearchBase(static::DB_TBL, 'os');
    }

    public static function getDeliveryFeeByOrderId($orderId, $shopUserId = 0)
    {
        $srch = self::getSearchObject();
        $srch->addCondition('os_order_id', '=', $orderId);
        if (0 < $shopUserId) {
            $srch->addCondition('os_user_id', '=', $shopUserId);
        }
        $srch->addMultipleFields(['os_invoice_number', 'os_user_id', 'os_shipping_user_fee']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $result = FatApp::getDb()->fetchAll($srch->getResultSet(), 'os_user_id');
        foreach ($result as $row) {
            $arr = 'null' != $row['os_shipping_user_fee'] ? json_decode($row['os_shipping_user_fee']) : [];
            foreach ($arr as $key => $val) {
                $result[$row['os_user_id']][$key] = $val;
            }
        }
        return $result;
    }

    public static function deliveryFee($orderId, $shopUserId, $shippingCharges)
    {
        $deliveryConfArr = self::getDeliveryFeeByOrderId($orderId, $shopUserId);
        if (empty($deliveryConfArr)) {
            return 0;
        }
        $deliveryConfArr = $deliveryConfArr[$shopUserId];

        $deliveryFee = $minCharges = $deliveryConfArr['suserfee_min_amount'] ?? 0;
        if (isset($deliveryConfArr['suserfee_percentage']) && 0 < $deliveryConfArr['suserfee_percentage']) {
            $deliveryFee =  $shippingCharges * ($deliveryConfArr['suserfee_percentage'] / 100);
        }

        return $deliveryFee = max($deliveryFee, $minCharges);
    }

    public static function getShippingCharges($orderId, $sellerId)
    {
        $srch = new OrderProductSearch(0, true);
        $srch->joinSellerProducts(0);
        $srch->joinOrderProductCharges(OrderProduct::CHARGE_TYPE_SHIPPING, 'opShip');
        $srch->addCondition('order_id', '=', $orderId);
        $srch->addCondition('op.op_selprod_user_id', '=', $sellerId);
        $srch->addCondition('op_product_type', '=', Product::PRODUCT_TYPE_PHYSICAL);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addFld('SUM(IFNULL(opShip.opcharge_amount,0)) as shippingCharges');
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        return $row['shippingCharges'] ?? 0;
    }

    public static function isValidDeliveryUser(int $osId, int $deliveryUserId): bool
    {
        $srch = self::getSearchObject();
        $srch->joinTable(OrderProduct::DB_TBL, 'INNER JOIN', 'op_order_id = os_order_id AND op_shop_id = os_shop_id', 'op');
        $srch->joinTable(OrderProduct::DB_TBL_OP_TO_SHIPPING_USERS, 'INNER JOIN', 'optsu_op_id = op_id', 'optsu');
        $srch->addCondition('os_id', '=', $osId);
        $srch->addCondition('optsu_user_id', '=', $deliveryUserId);
        $srch->doNotCalculateRecords();
        $result = FatApp::getDb()->fetch($srch->getResultSet());
        return !empty($result);
    }
}
