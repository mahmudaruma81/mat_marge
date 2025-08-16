ALTER TABLE `shops` ADD `passport` VARCHAR(255) NULL AFTER `phone`;
ALTER TABLE `shops` ADD `bi_number` VARCHAR(255) NULL AFTER `passport`;
ALTER TABLE `shops` ADD `is_vendor_verified` TINYINT NOT NULL DEFAULT '0' AFTER `bi_number`;
ALTER TABLE `shops` ADD `is_phone_verified` TINYINT NOT NULL DEFAULT '0' AFTER `is_vendor_verified`;
ALTER TABLE `shops` CHANGE `passport` `nif` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;
ALTER TABLE `shops` ADD `business_document` VARCHAR(255) NULL AFTER `nif`;
ALTER TABLE `shops` ADD `vendor_type` VARCHAR(255) NULL AFTER `nif`;

COMMIT;