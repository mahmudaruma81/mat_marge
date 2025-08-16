INSERT INTO `business_settings` (`id`, `type`, `value`, `lang`, `created_at`, `updated_at`) 
VALUES 
(NULL, 'whatsapp_chat', 0, NULL, current_timestamp(), current_timestamp());

DELETE FROM `permissions` WHERE `name`='facebook_chat';

INSERT INTO `permissions` (`id`, `name`, `section`, `guard_name`, `created_at`, `updated_at`) 
VALUES
(NULL, 'whatsapp_chat', 'setup_configurations', 'web', current_timestamp(), current_timestamp());
