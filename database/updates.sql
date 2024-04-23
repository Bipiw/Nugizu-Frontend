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


ALTER TABLE `tbl_product_numeric_attributes` ADD `prodnumattr_attrgrp_id` INT(11) NOT NULL AFTER `prodnumattr_product_id`;
ALTER TABLE `tbl_product_text_attributes` ADD `prodtxtattr_attrgrp_id` INT(11) NOT NULL AFTER `prodtxtattr_product_id`;

ALTER TABLE `tbl_product_numeric_attributes` DROP PRIMARY KEY, ADD PRIMARY KEY(`prodnumattr_product_id`, `prodnumattr_attrgrp_id`);

ALTER TABLE `tbl_product_text_attributes` DROP PRIMARY KEY, ADD PRIMARY KEY(`prodtxtattr_product_id`, `prodtxtattr_attrgrp_id`, `prodtxtattr_lang_id`);

ALTER TABLE `tbl_product_numeric_attributes` CHANGE `prodnumattr_num_1` `prodnumattr_num_1` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_2` `prodnumattr_num_2` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_3` `prodnumattr_num_3` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_4` `prodnumattr_num_4` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_5` `prodnumattr_num_5` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_6` `prodnumattr_num_6` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_7` `prodnumattr_num_7` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_8` `prodnumattr_num_8` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_9` `prodnumattr_num_9` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_10` `prodnumattr_num_10` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_11` `prodnumattr_num_11` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_12` `prodnumattr_num_12` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_13` `prodnumattr_num_13` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_14` `prodnumattr_num_14` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_15` `prodnumattr_num_15` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_16` `prodnumattr_num_16` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_17` `prodnumattr_num_17` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_18` `prodnumattr_num_18` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_19` `prodnumattr_num_19` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_20` `prodnumattr_num_20` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_21` `prodnumattr_num_21` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_22` `prodnumattr_num_22` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_23` `prodnumattr_num_23` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_24` `prodnumattr_num_24` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_25` `prodnumattr_num_25` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_26` `prodnumattr_num_26` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_27` `prodnumattr_num_27` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_28` `prodnumattr_num_28` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_29` `prodnumattr_num_29` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_30` `prodnumattr_num_30` VARCHAR(255) NOT NULL;

ALTER TABLE `tbl_products` ADD `product_rating` FLOAT(10,2) NOT NULL AFTER `product_ship_package`, ADD `product_total_reviews` INT(11) NOT NULL AFTER `product_rating`;
-- admin/PatchUpdate/updateProductRating------------
ALTER TABLE `tbl_product_category_relations` ADD INDEX( `pcr_parent_id`);
ALTER TABLE `tbl_meta_tags` ADD INDEX( `meta_record_id`);
ALTER TABLE `tbl_meta_tags` ADD INDEX( `meta_subrecord_id`);
ALTER TABLE `tbl_url_rewrite` ADD INDEX( `urlrewrite_custom`);
ALTER TABLE `tbl_url_rewrite` ADD INDEX( `urlrewrite_original`);
ALTER TABLE `tbl_product_special_prices` ADD INDEX( `splprice_price`);
CREATE TABLE `tbl_calculative_data` (
    `cd_key` INT NOT NULL,
    `cd_type` INT NOT NULL,
    `cd_value` VARCHAR(150) NOT NULL,
    PRIMARY KEY (`cd_key`)
) ENGINE = InnoDB;

ALTER TABLE `tbl_order_products` ADD `op_comments` VARCHAR(250) NOT NULL AFTER `op_rounding_off`;
INSERT INTO `tbl_language_labels` (`label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES
('APP_COMMENTS', 1, 'Comments', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption), label_type = VALUES(label_type);
INSERT INTO `tbl_language_labels` (`label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES
('APP_CART_EXISTING', 1, 'Do you want to replace existing shop items?', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption), label_type = VALUES(label_type);
INSERT INTO `tbl_language_labels` (`label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES
('APP_WRITE_COMMENT', 1, 'Write your Comment', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption), label_type = VALUES(label_type);
INSERT INTO `tbl_language_labels` (`label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES
('APP_LONG_MSG', 1, 'Your message is too long', 2),
('APP_EDIT_CHARACTERS', 1, 'Please edit it down to %s characters', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption), label_type = VALUES(label_type);

INSERT IGNORE INTO `tbl_language_labels` ( `label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES 
('FRM_AVAILABLE_FOR_CASH_ON_DELIVERY_(COD)', 1, 'Available for Cash on Delivery (COD) and Pay at Store', 1),
('FRM_PRODUCT_AVAILABLE_FOR_CASH_ON_DELIVERY', 1, 'Activate this if the product is available for COD and Pay at Store.
COD will work only if the fulfillment method is Shipping.
Pay at Store will work only if the fulfillment method is Pickup.', 1)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption);
