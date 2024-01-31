<?php

class AttributeGroup extends MyAppModel
{
    public const DB_TBL = 'tbl_attribute_groups';
    public const DB_TBL_PREFIX = 'attrgrp_';

    public const DB_TBL_ATTRIBUTES = 'tbl_attribute_group_attributes';
    public const DB_TBL_ATTRUTE_PREFIX = 'attr_';

    private $db;

    public function __construct($id = 0)
    {
        parent::__construct(static::DB_TBL, static::DB_TBL_PREFIX . 'id', $id);
        $this->db = FatApp::getDb();
    }
    
    public static function getSearchObject(int $langId = 0): object
    {
        $srch = new SearchBase(static::DB_TBL, 'ag');
        if ($langId > 0) {
            $srch->joinTable(static::DB_LANG_TBL, 'LEFT OUTER JOIN',
                    'ag_l.' . static::DB_TBL_LANG_PREFIX . 'attrgrp_id = ag.' . static::tblFld('id') . ' and
			ag_l.' . static::DB_TBL_LANG_PREFIX . 'lang_id = ' . $langId, 'ag_l');
        }
        return $srch;
    }
}
