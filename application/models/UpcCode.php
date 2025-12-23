<?php

class UpcCode extends MyAppModel
{
    public const DB_TBL = 'tbl_upc_codes';
    public const DB_TBL_PREFIX = 'upc_';

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'code_id', $id);
    }

    public static function getSearchObject()
    {
        $srch = new SearchBase(static::DB_TBL, 'upc_code');
        return $srch;
    }

    public static function getUpcCode($product_id, $optionvalue_id)
    {
        $product_id = FatUtility::int($product_id);
        $optionvalue_id = FatUtility::int($optionvalue_id);
        $db = FatApp::getDb();
        if (!$product_id || !$optionvalue_id) {
            trigger_error(Labels::getLabel('ERR_Invalid_Arguments', CommonHelper::getLangId()), E_USER_ERROR);
        }

        $srch = self::getSearchObject();

        $srch->addCondition(self::DB_TBL_PREFIX . 'product_id', '=', 'mysql_func_' . $product_id, 'AND', true);
        $srch->addCondition(self::DB_TBL_PREFIX . 'options', '=', 'mysql_func_' . $optionvalue_id, 'AND', true);
        $srch->addFld('upc_code');
        $srch->doNotCalculateRecords();
        $rs = $srch->getResultSet();
        $code = $db->fetch($rs);
        if (empty($code)) {
            return '';
        }
        return $code['upc_code'];
    }


    public static function getUpcDataByCode($code)
    {
        $srch = self::getSearchObject();
        $srch->addCondition(self::DB_TBL_PREFIX . 'code', '=', $code);
        $srch->joinTable(Product::DB_TBL, 'INNER JOIN', 'p.product_id=upc_code.upc_product_id  ', 'p');
        $srch->addCondition(Product::DB_TBL_PREFIX . 'deleted', '=', 'mysql_func_' . applicationConstants::NO, 'AND', true);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    public static function remove(int $product_id)
    {
        if (!FatApp::getDb()->deleteRecords(self::DB_TBL, array('smt' => self::DB_TBL_PREFIX . 'product_id = ?', 'vals' => array($product_id)))) {
            return false;
        }
        return true;
    }
}
