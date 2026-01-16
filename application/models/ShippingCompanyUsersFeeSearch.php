<?php

class ShippingCompanyUsersFeeSearch extends SearchBase
{
    public const DB_TBL = 'tbl_shipping_users_fee';
    public const DB_TBL_PREFIX = 'suserfee_';

    public function __construct($shipUserFeeId = 0)
    {
        parent::__construct(static::DB_TBL, 'suserfee');
    }

    public function joinUser(bool $joinCredentials = false)
    {
        $this->joinTable(
            User::DB_TBL,
            'LEFT JOIN',
            'suserfee_user_id = user_id'
        );

        if ($joinCredentials == true) {
            $this->joinTable(
                User::DB_TBL_CRED,
                'LEFT JOIN',
                'user_id = credential_user_id'
            );
        }
    }

    public function addKeywordSearch($keyword)
    {
        $cond = $this->addCondition('credential_username', 'like', '%'.$keyword.'%');
        $cond->attachCondition('user_name', 'like', '%'. $keyword .'%', 'OR');
    }

}
