<?php

class TimeSlot extends MyAppModel
{
    public const DB_TBL = 'tbl_time_slots';
    public const DB_TBL_PREFIX = 'tslot_';
    public const DB_TBL_RES_DATE = 'tbl_reserved_dates';
    public const DAY_INDIVIDUAL_DAYS = 1;
    public const DAY_ALL_DAYS = 2;

    public const DAY_SUNDAY = 0;
    public const DAY_MONDAY = 1;
    public const DAY_TUESDAY = 2;
    public const DAY_WEDNESDAY = 3;
    public const DAY_THURSDAY = 4;
    public const DAY_FRIDAY = 5;
    public const DAY_SATURDAY = 6;

    public const TIME_DIFF = 4;

    public const DATES_AVAILABLE = 1;
    public const DATES_UNAVAILABLE = 2;

    public array $shopsTimeSlots = [];
    public int $shopId = 0;

    /**
     * __contruct
     *
     * @param  int $timeSlotId
     * @return void
     */
    public function __construct(int $timeSlotId = 0)
    {
        parent::__construct(self::DB_TBL, self::DB_TBL_PREFIX . 'id', $timeSlotId);
    }

    public static function getSlotTypeArr(int $langId): array
    {
        return [
            self::DAY_INDIVIDUAL_DAYS => Labels::getLabel('LBL_Individual_Days', $langId),
            self::DAY_ALL_DAYS => Labels::getLabel('LBL_All_Days', $langId)
        ];
    }

    public static function getDateTypeArray(int $langId): array
    {
        return [
            self::DATES_AVAILABLE =>  Labels::getLabel('LBL_AVAILABLE', $langId),
            self::DATES_UNAVAILABLE =>  Labels::getLabel('LBL_UNAVAILABLE', $langId)
        ];
    }

    public static function getDaysArr(int $langId): array
    {
        return [
            self::DAY_SUNDAY => Labels::getLabel('LBL_SUNDAY', $langId),
            self::DAY_MONDAY => Labels::getLabel('LBL_MONDAY', $langId),
            self::DAY_TUESDAY => Labels::getLabel('LBL_TUESDAY', $langId),
            self::DAY_WEDNESDAY => Labels::getLabel('LBL_WEDNESDAY', $langId),
            self::DAY_THURSDAY => Labels::getLabel('LBL_THURSDAY', $langId),
            self::DAY_FRIDAY => Labels::getLabel('LBL_FRIDAY', $langId),
            self::DAY_SATURDAY => Labels::getLabel('LBL_SATURDAY', $langId),
        ];
    }

    public static function requiredBookableDatefields()
    {
        return array(
            ImportexportCommon::VALIDATE_POSITIVE_INT => array(
                'rdate_record_id',
            ),
            ImportexportCommon::VALIDATE_NOT_NULL => array(
                'rdate_type',
                'rdate_date',
            ),
        );
    }

    public static function validateBookableDatefields($columnIndex, $columnTitle, $columnValue, $langId)
    {
        $requiredFields = static::requiredBookableDatefields();
        return ImportexportCommon::validateFields($requiredFields, $columnIndex, $columnTitle, $columnValue, $langId);
    }

    public static function requiredServiceSlotsfields()
    {
        return array(
            ImportexportCommon::VALIDATE_POSITIVE_INT => array(
                'tslot_record_id',
            ),
            ImportexportCommon::VALIDATE_NOT_NULL => array(
                'tslot_availability',
                'tslot_day',
                'tslot_from_time',
                'tslot_to_time'
            ),
        );
    }

    public static function validateServiceSlotsfields($columnIndex, $columnTitle, $columnValue, $langId)
    {
        $requiredFields = static::requiredServiceSlotsfields();
        return ImportexportCommon::validateFields($requiredFields, $columnIndex, $columnTitle, $columnValue, $langId);
    }

    public static function getTimeSlotsArr($frequency = 30): array
    {
        $timeSlots = [];
        $startTime          = "00:00";
        $endTime            = "24:00";
        for ($i = strtotime($startTime); $i <= strtotime($endTime); $i = $i + $frequency * 60) {
            $timeSlots[date("H:i", $i)] = date("H:i", $i);
        }
        return $timeSlots;
    }

    public function timeSlotsByAddrId(int $addressId): array
    {
        $addressId = FatUtility::int($addressId);
        $srch = new SearchBase(static::DB_TBL, 'ts');
        $srch->addCondition(self::tblFld('record_id'), '=', 'mysql_func_' . $addressId, 'AND', true);
        $srch->addCondition(self::tblFld('type'), '!=', 'mysql_func_' . Address::TYPE_SHOP_DELIVERY, 'AND', true);
        $srch->addOrder(self::tblFld('day'), 'ASC');
        $srch->addOrder(self::tblFld('from_time'), 'ASC');
        $srch->doNotCalculateRecords();
        $rs = $srch->getResultSet();
        return  FatApp::getDb()->fetchAll($rs);
    }

    public function timeSlotsByAddrIdAndDay($addressId, $day)
    {
        $addressId = FatUtility::int($addressId);
        $srch = new SearchBase(static::DB_TBL, 'ts');
        $srch->addCondition(self::tblFld('record_id'), '=', 'mysql_func_' . $addressId, 'AND', true);
        $srch->addCondition(self::tblFld('type'), '!=', 'mysql_func_' . Address::TYPE_SHOP_DELIVERY, 'AND', true);
        $srch->addCondition(self::tblFld('day'), '=', $day);
        $srch->doNotCalculateRecords();
        $rs = $srch->getResultSet();
        return  FatApp::getDb()->fetchAll($rs);
    }

    public function timeSlotsByShopId(int $shopId, mixed $day = null, bool $activeSlots = false, bool $isAdmin = false): array
    {
        if (!$isAdmin) {
            if (!empty($this->shopsTimeSlots) && $this->shopId == $shopId) {
                return $this->shopsTimeSlots;
            }
            $this->shopId = $shopId;
        }


        $srch = new SearchBase(static::DB_TBL, 'ts');
        if ($this->getMainTableRecordId() > 0) {
            $srch->addCondition(self::DB_TBL_PREFIX . "id", '!=', $this->getMainTableRecordId());
        }
        $srch->addCondition(self::tblFld('record_id'), '=', 'mysql_func_' . $shopId, 'AND', true);
        $srch->addCondition(self::tblFld('type'), '=', 'mysql_func_' . Address::TYPE_SHOP_DELIVERY, 'AND', true);
        if (!is_null($day)) {
            $srch->addCondition(self::tblFld('day'), '=', $day);
        }

        if ($activeSlots) {
            $slotInterval = 0;
            if (0 != $shopId) {
                $slotInterval = ShopSpecifics::getAttributesById($shopId, 'shop_pickup_interval');
            }
            if (empty($slotInterval)) {
                $slotInterval = FatApp::getConfig('CONF_TIME_SLOT_ADDITION', FatUtility::VAR_INT, 60);
            }
            $validTime = date("H:i:s", strtotime('+' . $slotInterval . ' min'));
            $srch->addCondition(self::tblFld('from_time'), '>=', $validTime);
        }

        $srch->addOrder(self::tblFld('day'), 'ASC');
        $srch->addOrder(self::tblFld('from_time'), 'ASC');
        $srch->doNotCalculateRecords();
        return $this->shopsTimeSlots = FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    public function filterValidSlots(int $selProdId, string $date, array $timeSlotArr = [], int $validCount = 1): array
    {
        if (empty($timeSlotArr)) {
            return $timeSlotArr;
        }

        foreach ($timeSlotArr as $key => $slotVal) {
            $srch = new SearchBase(OrderProduct::DB_TBL_OP_BOOKING_SLOTS);
            $cnd = $srch->addCondition('opbs_time_to', '>', $slotVal['tslot_from_time'], 'AND');
            $cnd->attachCondition('opbs_time_from', '>', $slotVal['tslot_to_time'], 'OR');
            $srch->addMultipleFields(['count(*) as recordCount']);
            $srch->addCondition('opbs_date', '=', $date);
            $srch->addCondition('opbs_selprod_id', '=', $selProdId);
            $srch->doNotCalculateRecords();
            $srch->doNotLimitRecords();
            $row = FatApp::getDB()->fetch($srch->getResultSet());
            if (!empty($row) && $row['recordCount'] >= $validCount) {
                unset($timeSlotArr[$key]);
            }
        }
        return array_values($timeSlotArr);
    }

    public function timeSlotsBySelprodId(int $selprod_id, int $shopId = 0, mixed $day = null, bool $activeSlots = false, bool $isAdmin = false): array
    {
        if (!$isAdmin) {
            if (!empty($this->shopsTimeSlots) && $this->shopId == $shopId) {
                return $this->shopsTimeSlots;
            }
            $this->shopId = $shopId;
        }

        $srch = new SearchBase(static::DB_TBL, 'ts');
        $srch->addCondition(self::tblFld('record_id'), '=', 'mysql_func_' . $selprod_id, 'AND', true);
        $srch->addCondition(self::tblFld('type'), '=', 'mysql_func_' . Address::TYPE_PROD_AVAILABILITY, 'AND', true);

        if ($this->getMainTableRecordId() > 0) {
            $srch->addCondition(self::DB_TBL_PREFIX . "id", '!=', $this->getMainTableRecordId());
        }

        if (!is_null($day)) {
            $srch->addCondition(self::tblFld('day'), '=', $day);
        }

        if ($activeSlots) {
            $slotInterval = 0;
            if (0 != $shopId) {
                $slotInterval = ShopSpecifics::getAttributesById($shopId, 'shop_pickup_interval');
            }
            if (empty($slotInterval)) {
                $slotInterval = FatApp::getConfig('CONF_TIME_SLOT_ADDITION', FatUtility::VAR_INT, 60);
            }
            $validTime = date("H:i:s", strtotime('+' . $slotInterval . ' min'));
            $srch->addCondition(self::tblFld('from_time'), '>=', $validTime);
        }

        $srch->addOrder(self::tblFld('day'), 'ASC');
        $srch->addOrder(self::tblFld('from_time'), 'ASC');
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    /**
     * getReservedDatesBySelProdId
     *
     * @param  int $selprod_id
     * @return array
     */
    public static function getReservedDatesBySelProdId(int $selprod_id): array
    {
        if (1 > $selprod_id) {
            return [];
        }
        $srch = new SearchBase(static::DB_TBL_RES_DATE, 'ud');
        $srch->addCondition('rdate_record_id', '=', 'mysql_func_' . $selprod_id, 'AND', true);
        $srch->addCondition('rdate_type', 'IN', [TimeSlot::DATES_AVAILABLE, TimeSlot::DATES_UNAVAILABLE]);
        $srch->addFld('rdate_date');
        $srch->addOrder('rdate_date', 'ASC');
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    public static function getReservedTypeBySelprodId(int $selprod_id)
    {
        if (0 == $selprod_id) {
            return self::DATES_UNAVAILABLE;
        }
        $srch = new SearchBase(static::DB_TBL_RES_DATE, 'ud');
        $srch->addCondition('rdate_record_id', '=', 'mysql_func_' . $selprod_id, 'AND', true);
        $srch->addCondition('rdate_type', 'IN', [TimeSlot::DATES_AVAILABLE, TimeSlot::DATES_UNAVAILABLE]);
        $srch->addFld('rdate_type');
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $row = FatApp::getDb()->fetch($srch->getResultSet(), 'rdate_type');
        if ($row) {
            return $row['rdate_type'];
        }
        return self::DATES_UNAVAILABLE;
    }

    public static function shopHasTimeSlots(int $shopId): bool
    {
        if (1 > $shopId) {
            return false;
        }
        $srch = new SearchBase(static::DB_TBL, 'ts');
        $srch->addFld(self::DB_TBL_PREFIX . "id");
        $srch->addCondition(self::tblFld('record_id'), '=', 'mysql_func_' . $shopId, 'AND', true);
        $srch->addCondition(self::tblFld('type'), '=', 'mysql_func_' . Address::TYPE_SHOP_DELIVERY, 'AND', true);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $slot = FatApp::getDb()->fetch($srch->getResultSet());
        return (is_array($slot) && !empty($slot));
    }

    public function validateDeliverySlots(string $startTime, string $endTime, int $recordId, int $slotType): bool
    {
        if ($startTime == '' || $endTime == '') {
            $this->error = Labels::getLabel("ERR_EMPTY_TIMINGS_ARE_NOT_ACCEPTED", $this->commonLangId);
            return false;
        }

        $hoursRange = array_unique(CommonHelper::hoursRange(0, 86400, 60 * 30));
        if (!in_array($startTime, $hoursRange) || !in_array($endTime, $hoursRange)) {
            $this->error = Labels::getLabel("ERR_TIMINGS_SHOULD_BE_IN_HALF_HOURS_RANGE", $this->commonLangId);
            return false;
        }

        if (strtotime($startTime) >= strtotime($endTime)) {
            $this->error = Labels::getLabel('ERR_SLOT_START_TIMING_CAN_NOT_BE_GREATER_THAN_OR_EQUAL_TO_END_TIMING.', $this->commonLangId);
            return false;
        }

        $time1 = new DateTime($startTime);
        $time2 = new DateTime($endTime);
        $diff = $time1->diff($time2);

        if ((self::TIME_DIFF * 60) < (($diff->h * 60) + ($diff->i))) {
            $msg = Labels::getLabel('ERR_SLOT_INTERVAL_SHOULD_BE_LESS_THAN_EQUAL_TO_{INTERVAL}_HOURS.', $this->commonLangId);
            $this->error = CommonHelper::replaceStringData($msg, ['{INTERVAL}' => self::TIME_DIFF]);
            return false;
        }

        $srch = new SearchBase(self::DB_TBL);
        $srch->addCondition('tslot_record_id', '=', $recordId);
        $srch->addCondition('tslot_from_time', '=', $startTime);
        $srch->addCondition('tslot_to_time', '=', $endTime);
        $srch->addCondition('tslot_type', '=', $slotType);
        if ($this->getMainTableRecordId() > 0) {
            $srch->addCondition(self::DB_TBL_PREFIX . "id", '!=', $this->getMainTableRecordId());
        }
        $srch->doNotCalculateRecords();
        $slotsData = FatApp::getDb()->fetchAll($srch->getResultSet());

        if (count($slotsData) > 0) {
            $this->error = Labels::getLabel('ERR_SAME_SLOT_CAN_NOT_BE_ADDED_AGAIN', $this->commonLangId);
            return false;
        }
        return true;
    }

    public function delete(int $slotType, int $recordId)
    {
        $whr = array('smt' => 'tslot_id = ? AND tslot_type = ? AND tslot_record_id = ?', 'vals' => array($this->getMainTableRecordId(), $slotType, $recordId));

        $db = FatApp::getDb();
        if (!$db->deleteRecords(static::DB_TBL, $whr)) {
            $this->error = $db->getError();
            return false;
        }
        return true;
    }

    public static function validateActiveDate(string $date, array $datesArr, string $dateType): string
    {
        if (empty($date)) {
            return '';
        }

        if (in_array($date, $datesArr) && $dateType == TimeSlot::DATES_UNAVAILABLE) {
            return '';
        }

        if (!in_array($date, $datesArr) && $dateType == TimeSlot::DATES_AVAILABLE) {
            return '';
        }

        return $date;
    }

    public static function convertStringToArr(string $slotString)
    {
        $slot = explode('|', $slotString);
        $date = $slot[1] ?? '';
        $slotId = $slot[0] ?? 0;
        $slotId = FatUtility::int($slotId, FatUtility::VAR_INT, 0);

        if (empty($date) || 1 > $slotId) {
            return [];
        }

        $data = TimeSlot::getAttributesById($slotId);
        if (empty($data)) {
            return [];
        }

        return [
            'date' => $date,
            'tslot_id' => $data['tslot_id'],
            'tslot_from_time' => $data['tslot_from_time'],
            'tslot_to_time' => $data['tslot_to_time']
        ];
    }

    /**
     * Summary of updateBookedSlots
     * @param int $op_id
     * @param string $error
     * @return bool
     */
    public static function updateBookedSlots(int $op_id, string &$error = ''): bool
    {
        $srch = OrderProductSpecifics::getSearchObject();
        $srch->addCondition('ops_op_id', '=', 'mysql_func_' . $op_id, 'AND', true);
        $srch->addFld('ops_booked_slots');
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        if (!empty($row)) {
            $bookedSlots = json_decode($row['ops_booked_slots'], true);
            foreach ($bookedSlots['booked_slots'] as $slots) {
                $bookingSlots = new TableRecord(OrderProduct::DB_TBL_OP_BOOKING_SLOTS);
                $bookingSlots->assignValues($slots);
                if (!$bookingSlots->addNew(array(), $bookingSlots->getFlds())) {
                    $error = $bookingSlots->getError();
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Summary of removeOpSlots
     * @param int $opId
     * @return bool
     */
    public static function removeOpSlots(int $opId = 0): bool
    {
        if (!FatApp::getDb()->deleteRecords(OrderProduct::DB_TBL_OP_BOOKING_SLOTS, array('smt' => 'opbs_op_id = ?', 'vals' => array($opId)))) {
            return false;
        }
        return true;
    }

    public static function validateSlots(array $slots): array
    {
        if (empty($slots)) {
            return [];
        }

        $now        = new DateTime();
        $today      = $now->format('Y-m-d');

        foreach ($slots as $key => $slot) {
            // Normalize from_time
            $fromTime = DateTime::createFromFormat('Y-m-d H:i:s', $slot['time_slot_date'] . ' ' . $slot['time_slot_from_time'])
                        ?: DateTime::createFromFormat('Y-m-d H:i', $slot['time_slot_date'] . ' ' . $slot['time_slot_from_time']);

            if (!$fromTime) {
                // Skip invalid format
                unset($slots[$key]);
                continue;
            }

            // if slot is today and starts before current time, remove it
            if (($slot['time_slot_date'] === $today && $fromTime < $now) || $slot['time_slot_date'] <= $today) {
                unset($slots[$key]);
            }
        }

        return $slots;
    }

}
