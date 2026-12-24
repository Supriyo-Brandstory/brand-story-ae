<?php
// Migration file: 20261224062010_create_footer_contents_table.php
return new class {
    public function up($db)
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `footer_contents` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `page_url` VARCHAR(255) NOT NULL UNIQUE,
            `title` VARCHAR(255) NULL,
            `html_content` LONGTEXT NULL,
            `css_content` LONGTEXT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down($db)
    {
        $db->exec("DROP TABLE IF EXISTS `footer_contents`;");
    }
};
