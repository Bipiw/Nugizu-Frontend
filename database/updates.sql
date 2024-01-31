INSERT IGNORE INTO `tbl_language_labels` ( `label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES 
('APP_ASK_A_QUESTIONS', 1, 'Ask a question', 2),
('APP_ASK_QUESTIONS', 1, 'Ask a question', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption);

ALTER TABLE `tbl_users` ADD `user_has_valid_subscription` TINYINT(1) NOT NULL COMMENT 'For sellers.' AFTER `user_order_tracking_url`;
INSERT INTO `tbl_cron_schedules` (`cron_name`, `cron_command`, `cron_duration`, `cron_active`)
VALUES ('Update Valid Subscription User Flag', 'Cronjob/updateValidSubscription', 1440, 1)
ON DUPLICATE KEY UPDATE cron_duration = VALUES(cron_duration), cron_active = 1;
-- admin/PatchUpdate/updateValidSubscription------------
INSERT INTO `tbl_language_labels` (`label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES
('LBL_COPYRIGHT_TEXT', 1, 'Copyright {YEAR} {PRODUCT}', 3)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption);
ALTER TABLE `tbl_upc_codes` ADD INDEX(`upc_code`);
ALTER TABLE `tbl_upc_codes` ADD INDEX(`upc_product_id`);

/*************************/

ALTER TABLE `tbl_attribute_groups` CHANGE `attrgrp_name` `attrgrp_identifier` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

CREATE TABLE `tbl_attribute_groups_lang` (
  `attrgrplang_attrgrp_id` int(10) NOT NULL,
  `attrgrplang_lang_id` int(10) NOT NULL,
  `attrgrp_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

ALTER TABLE `tbl_attribute_groups_lang`
  ADD PRIMARY KEY (`attrgrplang_attrgrp_id`,`attrgrplang_lang_id`);

ALTER TABLE `tbl_attribute_group_attributes` ADD `attr_prodcat_id` INT(11) NOT NULL AFTER `attr_id`, ADD `attr_active` INT NOT NULL DEFAULT '1' AFTER `attr_fld_name`, ADD `attr_display_in_filter` INT NOT NULL DEFAULT '0' AFTER `attr_active`, ADD `attr_display_in_listing` TINYINT(4) NOT NULL AFTER `attr_display_in_filter`;
