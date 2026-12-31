<?php
// Migration file: 20261231111213_create_breadcrumbs_table.php
return new class {
    public function up($db)
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `breadcrumbs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `page_url` VARCHAR(255) NOT NULL UNIQUE,
            `items_json` LONGTEXT NOT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down($db)
    {
        $db->exec("DROP TABLE IF EXISTS `breadcrumbs`;");
    }
};
