<?php

class Thread extends MyAppModel
{
    public const DB_TBL = 'tbl_threads';
    public const DB_TBL_PREFIX = 'thread_';

    public const DB_TBL_THREAD_MESSAGES = 'tbl_thread_messages';
    public const DB_TBL_THREAD_MESSAGES_PREFIX = 'message_';

    public const THREAD_TYPE_PRODUCT = 1;
    public const THREAD_TYPE_SHOP = 2;
    public const THREAD_TYPE_ORDER_PRODUCT = 3;

    public const MESSAGE_IS_READ = 0;
    public const MESSAGE_IS_UNREAD = 1;

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
    }

    public static function getSearchObject()
    {
        $srch = new SearchBase(static::DB_TBL, 't');
    }

    public static function getThreadTypeArr($langId)
    {
        $langId = FatUtility::int($langId);
        if ($langId < 1) {
            $langId = FatApp::getConfig('CONF_ADMIN_DEFAULT_LANG');
        }
        return array(
            static::THREAD_TYPE_PRODUCT => Labels::getLabel('LBL_Message_Product', $langId),
            static::THREAD_TYPE_SHOP => Labels::getLabel('LBL_Order_Message_Shop', $langId),
         //   static::THREAD_TYPE_ORDER_PRODUCT => Labels::getLabel('LBL_Message_Order', $langId),
        );
    }

    public static function getAttributesById($recordId, $attr = null)
    {
        $recordId = FatUtility::convertToType($recordId, FatUtility::VAR_INT);
        if (1 > $recordId) {
            return false;
        }
        $db = FatApp::getDb();
        $srch = new SearchBase(static::DB_TBL_THREAD_MESSAGES);
        $srch->addCondition('message_id', '=', 'mysql_func_' . $recordId, 'AND', true);
        $srch->joinTable(static::DB_TBL, 'LEFT JOIN', 'message_thread_id = th.thread_id', 'th');
        if (null != $attr) {
            if (is_array($attr)) {
                $srch->addMultipleFields($attr);
            } elseif (is_string($attr)) {
                $srch->addFld($attr);
            }
        }
        $srch->doNotCalculateRecords();
        $rs = $srch->getResultSet();
        $row = $db->fetch($rs);
        if (!is_array($row)) {
            return false;
        }
        if (is_string($attr)) {
            return $row[$attr];
        }
        return $row;
    }

    public function addThreadMessages($data)
    {
        if (empty($data)) {
            return false;
        }
        if (!FatApp::getDb()->insertFromArray(Thread::DB_TBL_THREAD_MESSAGES, $data)) {
            $this->error = FatApp::getDb()->getError();
        }
        return FatApp::getDb()->getInsertId();
    }

    public function updateThreadMessages($data, $messageId)
    {
        if (empty($data)) {
            return false;
        }
        if (!FatApp::getDb()->updateFromArray(
            Thread::DB_TBL_THREAD_MESSAGES,
            $data,
            array(
                'smt' => '`message_id` = ?',
                'vals' => array(
                    $messageId
                )
            )
        )) {
            $this->error = FatApp::getDb()->getError();
        }
        return true;
    }

    public function getMessageCount($userId, $type = false, $startDate = false, $endDate = false)
    {
        $srch = new SearchBase(static::DB_TBL_THREAD_MESSAGES, 'ttm');
        $srch->joinTable(Thread::DB_TBL, 'LEFT OUTER JOIN', 'ttm.message_thread_id = tth.thread_id', 'tth');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addCondition('message_deleted', '=', 'mysql_func_' . applicationConstants::NO, 'AND', true);
        if ($type) {
            $srch->addCondition('message_is_unread', '=', $type);
        }
        if ($startDate) {
            $startDate = FatDate::convertDatetimeToTimestamp($startDate);
            $startDate = date('Y-m-d', strtotime($startDate));
            $srch->addCondition('ttm.message_date', '>=', $startDate . ' 00:00:00');
        }
        if ($endDate) {
            $endDate = FatDate::convertDatetimeToTimestamp($endDate);
            $endDate = date('Y-m-d', strtotime($endDate));
            $srch->addCondition('ttm.message_date', '<=', $endDate . ' 23:59:59');
        }

        if ($this->mainTableRecordId > 0) {
            $srch->addCondition('message_thread_id', '=', 'mysql_func_' . $this->mainTableRecordId, 'AND', true);
        }
        $parentAndThierChildIds = User::getParentAndTheirChildIds($userId);
        if (isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'])) {
            switch ($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) {
                case 'B':
                    $srch->addCondition('tth.thread_started_by', '=', UserAuthentication::getLoggedUserId());
                    break;
                case 'S':
                    $srch->addCondition('tth.thread_started_by', '!=', UserAuthentication::getLoggedUserId());
                    break;
            }
        }

        $srch->addCondition('ttm.message_to', 'in', $parentAndThierChildIds);
        /* $cnd->attachCondition('ttm.message_to','=',$userId,'OR'); */

        $srch->addMultipleFields(array("count(ttm.message_id) as UnreadMessageCount"));
        $rs = $srch->getResultSet();
        if (!$rs) {
            return 0;
        }
        $res = FatApp::getDb()->fetch($rs);
        return $res['UnreadMessageCount'];
    }

    public function markUserMessageRead($threadId, $userId)
    {
        if (FatApp::getDb()->updateFromArray('tbl_thread_messages', array('message_is_unread' => self::MESSAGE_IS_READ), array('smt' => '`message_thread_id`=? AND `message_to`=? ', 'vals' => array($threadId, $userId)))) {
            return true;
        }

        $this->error = FatApp::getDb()->getError();
        return false;
    }

    public function markMessageReadFromUserArr($threadId, $userIds)
    {
        if (FatApp::getDb()->query('update tbl_thread_messages set message_is_unread = ' . self::MESSAGE_IS_READ . ' where message_thread_id = ' . $threadId . ' and  message_to in (' . implode(',', $userIds) . ')')) {
            return true;
        }
        $this->error = FatApp::getDb()->getError();
        return false;
    }

    public function deleteThreadMessage($message_id)
    {
        if (!$message_id) {
            $this->error = Labels::getLabel('ERR_Invalid_Request', CommonHelper::getLangId());
            return false;
        }

        $db = FatApp::getDb();
        if (!$db->updateFromArray(static::DB_TBL_THREAD_MESSAGES, array(static::DB_TBL_THREAD_MESSAGES_PREFIX . 'deleted' => 1), array('smt' => static::DB_TBL_THREAD_MESSAGES_PREFIX . 'id = ?', 'vals' => array($message_id)))) {
            $this->error = $db->getError();
            return false;
        }
        return true;
    }
}
