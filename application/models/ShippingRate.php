<?php
class ShippingRate extends MyAppModel
{
    const DB_TBL = 'tbl_shipping_rates';
    const DB_TBL_PREFIX = 'shiprate_';

    const DB_TBL_LANG = 'tbl_shipping_rates_lang';
    const DB_TBL_LANG_PREFIX = 'shipratelang_';

    const CONDITION_TYPE_PRICE = 1;
    const CONDITION_TYPE_WEIGHT = 2;
    const CONDITION_TYPE_DISTANCE = 3;


    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
        $this->db = FatApp::getDb();
    }

    public static function getSearchObject($langId)
    {
        $srch = new SearchBase(static::DB_TBL, 'srate');
        if ($langId > 0) {
            $srch->joinTable(
                static::DB_TBL_LANG,
                'LEFT OUTER JOIN',
                'ratelang.' . static::DB_TBL_LANG_PREFIX . 'shiprate_id = srate.' . static::tblFld('id') . ' and ratelang.' . static::DB_TBL_LANG_PREFIX . 'lang_id = ' . $langId,
                'ratelang'
            );
        }
        return $srch;
    }

    public static function getConditionTypes($langId, $zoneId = 0)
    {
        $arr = [
            self::CONDITION_TYPE_PRICE => Labels::getLabel('LBL_Item_price', $langId)
        ];

        if (FatApp::getConfig("CONF_PRODUCT_WEIGHT_ENABLE", FatUtility::VAR_INT, 1)) {
            $arr[self::CONDITION_TYPE_WEIGHT] = Labels::getLabel('LBL_Item_weight_(KG)', $langId);
        }

        if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)) {
            if (0 < $zoneId) {
                // Add condition to display this option for order level shipping profile with rest of the world.
            }
            $arr[self::CONDITION_TYPE_DISTANCE] = Labels::getLabel('LBL_DISTANCE_BASED_(miles)', $langId);
        }
        return $arr;
    }
}
