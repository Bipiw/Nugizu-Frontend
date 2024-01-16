<?php

class ShippingCompanyUsersFee extends MyAppModel
{
    public const DB_TBL = 'tbl_shipping_users_fee';
    public const DB_TBL_PREFIX = 'suserfee_';

    public function __construct($shipUserFeeId = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $shipUserFeeId);
    }

    public function getFeeList(array $attr = [], array $criteria = [])
    {
        $srch = new ShippingCompanyUsersFeeSearch();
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

    public function getFeeDataById(array $attr = [])
    {
        $id = $this->getMainTableRecordId();

        $srch = new ShippingCompanyUsersFeeSearch();
        $srch->addCondition('suserfee_id', '=', $id);
        $srch->joinUser();

        if (count($attr) > 0) {
            $srch->addMultipleFields($attr);
        } else {
            $srch->addMultipleFields(
                [
                    'suserfee_user_id',
                    'user_name',
                    'suserfee_percentage',
                    'suserfee_id',
                    'suserfee_min_amount',
                ]
            );
        }
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    public function save()
    {
        if ($this->getMainTableRecordId() == 0) {
            $this->setFldValue('suserfee_added_on', 'mysql_func_NOW()', true);
        }
        return parent::save();
    }

}
