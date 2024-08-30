<?php

class DeliveryCoordinates extends MyAppModel
{
    const DB_TBL = 'tbl_delivery_coordinates';
    const DB_TBL_PREFIX = 'dcord_';

    public const ATTR = [
        self::DB_TBL_PREFIX . 'id',
        self::DB_TBL_PREFIX . 'os_id',
        self::DB_TBL_PREFIX . 'lat',
        self::DB_TBL_PREFIX . 'lng',
        self::DB_TBL_PREFIX . 'updated_on',
    ];

    /**
     * __construct
     *
     * @param  mixed $id
     * @return void
     */
    public function __construct(int $id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
        $this->objMainTableRecord->setSensitiveFields([static::DB_TBL_PREFIX . 'id']);
    }

    /**
     * getSearchObject
     *
     * @param  bool $joinOrder
     * @param  bool $joinShop
     * @param  int $langId
     * @return DeliveryCoordinatesSearch
     */
    public static function getSearchObject(bool $joinOrder = false, bool $joinShop = false, int $langId = 0): DeliveryCoordinatesSearch
    {
        $srch = new DeliveryCoordinatesSearch();

        if ($joinOrder || $joinShop) {
            $srch->joinOrderShops();
        }

        if ($joinOrder) {
            $srch->joinOrder();
        }

        if ($joinShop) {
            $srch->joinShop($langId);
        }

        return $srch;
    }

    /**
     * add
     *
     * @param  array $data
     * @return bool
     */
    public function add(array $data): bool
    {
        $this->assignValues($data);
        if (!$this->save()) {
            $msg = $this->getError();
            if (false !== strpos(strtolower($msg), 'duplicate')) {
                $msg = Labels::getLabel('ERR_DUPLICATE_RECORD_NAME');
            }
            $this->error = $msg;
            return false;
        }
        return true;
    }

    /**
     * getLatest
     *
     * @param  int $osId
     * @param  array $attr
     * @return array
     */
    public function getLatest(int $osId = 0, array $attr = []): array
    {
        if (empty($osId)) {
            return [];
        }

        $srch = static::getSearchObject();
        $srch->addOrder(self::DB_TBL_PREFIX . 'id', 'DESC');
        if (!empty($attr)) {
            $srch->addMultipleFields($attr);
        }

        $srch->addCondition(self::DB_TBL_PREFIX . 'os_id', '=', $osId);
        $srch->setPageSize(1);
        return (array) FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * getAll
     *
     * @param  int $osId
     * @param  array $attr
     * @return array
     */
    public function getAll(int $osId = 0, array $attr = []): array
    {
        if (empty($osId)) {
            return [];
        }

        $srch = static::getSearchObject();

        if (!empty($attr)) {
            $srch->addMultipleFields($attr);
        }

        $srch->addCondition(self::DB_TBL_PREFIX . 'os_id', '=', $osId);
        return (array) FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    /**
     * deleteAll
     *
     * @param  int $osId
     * @return bool
     */
    public function deleteAll(int $osId): bool
    {
        if (1 > $osId) {
            $this->error = Labels::getLabel('ERR_INVALID_REQUEST');
            return false;
        }

        if (!FatApp::getDb()->deleteRecords($this->mainTableName, array('smt' => self::DB_TBL_PREFIX . 'os_id = ?', 'vals' => array($osId)))) {
            $this->error = FatApp::getDb()->getError();
            return false;
        }
        return true;
    }
}
