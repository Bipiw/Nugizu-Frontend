<?php

class ShippingCompanyUsersFee extends MyAppModel
{
    public const DB_TBL = 'tbl_shipping_users_fee';
    public const DB_TBL_PREFIX = 'suserfee_';

    public function __construct($shipUserFeeId = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $shipUserFeeId);
    }

    public static function getSearchObject()
    {
        $srch = new ShippingCompanyUsersFeeSearch();
        return $srch;
    }

    public static function geListObject(array $attr = [], array $criteria = [])
    {
        $srch = self::getSearchObject();
        $srch->joinUser(true);                  //For admin the id is 0.
        if (count($attr) > 0) {
            $srch->addMultipleFields($attr);
        }

        if (!empty($criteria['keyword'])) {
            $srch->addKeywordSearch($criteria['keyword']);
        }
        if (!empty($criteria['user_parent'])) {
            $srch->addCondition('user_parent', '=', $criteria['user_parent']);
        }
        if (!empty($criteria['shop_id'])) {
            $srch->addCondition('suserfee_shop_id', '=', $criteria['shop_id']);
        } else {
            $srch->addCondition('suserfee_shop_id', '=', applicationConstants::NO);
        }

        return $srch;
    }

    public function isFeeExistsByUserId(int $userId, int $shopId = 0)
    {
        $userId = FatUtility::int($userId);

        $srch = new ShippingCompanyUsersFeeSearch();
        $cnd = $srch->addCondition('suserfee_user_id', '=', $userId);
        $cnd->attachCondition('suserfee_shop_id', '=', $shopId, 'AND');

        $feeId = $this->getMainTableRecordId();
        if ($feeId > 0) {
            $srch->addCondition('suserfee_id', '!=', $feeId);
        }

        $srch->addFld('suserfee_id');
        $srch->doNotCalculateRecords();
        if (FatApp::getDb()->fetch($srch->getResultSet())) {
            return true;
        }

        return false;
    }

    public function save()
    {
        if ($this->getMainTableRecordId() == 0) {
            $this->setFldValue('suserfee_added_on', 'mysql_func_NOW()', true);
        }
        return parent::save();
    }

    public static function getValueArr($userId, $shipByShopId)
    {
        $srch = new ShippingCompanyUsersFeeSearch();
        $srch->doNotCalculateRecords();
        $srch->addCondition('suserfee_user_id', '=', $userId);
        $srch->addCondition('suserfee_shop_id', '=', $shipByShopId);
        if ($row = FatApp::getDb()->fetch($srch->getResultSet())) {
            return [
                'suserfee_min_amount' => $row['suserfee_min_amount'],
                'suserfee_percentage' => $row['suserfee_percentage'],
            ];
        }

        $srch = new ShippingCompanyUsersFeeSearch();
        $srch->doNotCalculateRecords();
        $srch->addCondition('suserfee_user_id', '=', 0);
        $srch->addCondition('suserfee_shop_id', '=', $shipByShopId);
        if ($row = FatApp::getDb()->fetch($srch->getResultSet())) {
            return [
                'suserfee_min_amount' => $row['suserfee_min_amount'],
                'suserfee_percentage' => $row['suserfee_percentage'],
            ];
        }

        return [];
    }
}
