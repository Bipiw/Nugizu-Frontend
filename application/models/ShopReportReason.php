<?php

class ShopReportReason extends MyAppModel
{
    public const DB_TBL = 'tbl_report_reasons';
    public const DB_TBL_PREFIX = 'reportreason_';

    public const DB_TBL_LANG = 'tbl_report_reasons_lang';

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
    }

    public static function getSearchObject($langId = 0)
    {
        $langId = FatUtility::int($langId);
        $srch = new SearchBase(static::DB_TBL, 'reportreason');

        if ($langId > 0) {
            $srch->joinTable(
                static::DB_TBL_LANG,
                'LEFT OUTER JOIN',
                'reportreason_l.reportreasonlang_reportreason_id = reportreason.reportreason_id
			AND reportreasonlang_lang_id = ' . $langId,
                'reportreason_l'
            );
        }
        return $srch;
    }

    public static function getReportReasonArr($langId = 0, $returnObj = false)
    {
        $srch = static::getSearchObject($langId);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addMultipleFields(array('reportreason_id', 'IFNULL(reportreason_title, reportreason_identifier) as reportreason_title'));
        $srch->addOrder('reportreason_title');

        if (true === $returnObj) {
            return $srch;
        }
        $rs = $srch->getResultSet();
        return FatApp::getDb()->fetchAllAssoc($rs);
    }
}
