<?php

class DeliveryCoordinatesSearch extends SearchBase
{
    private bool $joinPickupDetailTbl = false;
    public function __construct()
    {
        parent::__construct(DeliveryCoordinates::DB_TBL, 'dcord');
    }

    function joinOrderShops(): void
    {
        $this->joinPickupDetailTbl = true;
        $this->joinTable(OrderShop::DB_TBL, 'INNER JOIN', 'os.os_id = dcord_os_id', 'os');
    }

    function joinOrder(): void
    {
        if (false === $this->joinPickupDetailTbl) {
            trigger_error(Labels::getLabel('ERR_PLEASE_CALL_joinOrderShops.'), E_USER_ERROR);
        }
        $this->joinTable(Orders::DB_TBL, 'INNER JOIN', 'do.order_id = os.os_order_id', 'do');
    }

    function joinShop(int $langId = 0): void
    {
        if (false === $this->joinPickupDetailTbl) {
            trigger_error(Labels::getLabel('ERR_PLEASE_CALL_joinOrderShops.'), E_USER_ERROR);
        }
        $this->joinTable(Shop::DB_TBL, 'INNER JOIN', 'dos.shop_id = os.os_shop_id AND dos.shop_user_id = os.os_user_id', 'dos');
        if (0 < $langId) {
            $this->joinTable(Shop::DB_TBL_LANG, 'LEFT JOIN', 'dsp_l.shop_id = shp.shop_id AND dsp_l.shoplang_lang_id = ' . $langId, 'dsp_l');
        }
    }
}
