<?php
function upgrade_module_3_2_5($module)
{
    DebugLogger::log("[EGOI-PS1.7]::" . __FUNCTION__ . "::LOG: START UPGRADE TO 3.2.5");

    // SMS send log used to rate limit transactional SMS for guest orders
    $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'egoi_sms_notif_send_log` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `mobile` varchar(32) NOT NULL,
              `is_guest` tinyint(1) NOT NULL DEFAULT \'0\',
              `date_add` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_mobile_date` (`mobile`, `date_add`),
              KEY `idx_guest_date` (`is_guest`, `date_add`)
            ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

    if (!Db::getInstance()->execute($sql)) {
        DebugLogger::log("[EGOI-PS1.7]::" . __FUNCTION__ . "::ERROR: Failed to create egoi_sms_notif_send_log");
        return false;
    }

    // Drop field mappings that are no longer allowed (e.g. passwd, secure_key, unknown E-goi fields)
    $allowedPs = array_map('pSQL', SmartMarketingPs::ALLOWED_PS_MAP_FIELDS);
    $allowedEgoi = array_map('pSQL', SmartMarketingPs::ALLOWED_EGOI_MAP_FIELDS);
    Db::getInstance()->delete(
        'egoi_map_fields',
        "ps NOT IN ('" . implode("','", $allowedPs) . "')"
        . " OR (egoi NOT IN ('" . implode("','", $allowedEgoi) . "') AND egoi NOT REGEXP '^extra_[0-9]+$')"
    );

    DebugLogger::log("[EGOI-PS1.7]::" . __FUNCTION__ . "::UPGRADE TO 3.2.5 SUCCESSFUL");

    return true;
}
