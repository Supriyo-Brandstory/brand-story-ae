<?php
// Migration file: 20261229073539_create_related_services_table.php
return new class {
    public function up($db)
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `related_services` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `page_url` VARCHAR(255) NOT NULL UNIQUE,
            `section_title` VARCHAR(255) NOT NULL DEFAULT 'Explore Related Services',
            `services_json` LONGTEXT NOT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $seedServices = json_encode([
            ['title' => 'Logo Designing in Dubai', 'url' => '/logo-designing-dubai/'],
            ['title' => 'Website Design Company in Dubai', 'url' => '/website-design-company-in-dubai/'],
            ['title' => 'Creative Advertising in Dubai', 'url' => '/creative-advertising-agency-in-dubai/'],
            ['title' => 'UI/UX Design Company in Dubai', 'url' => '/ui-ux-design-company-in-dubai/'],
            ['title' => 'Social Media Marketing in Dubai', 'url' => '/social-media-marketing-agency-in-dubai/'],
            ['title' => 'Video Marketing in Dubai', 'url' => '/video-marketing-agency-dubai/'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $stmt = $db->prepare("INSERT IGNORE INTO `related_services` (`page_url`, `section_title`, `services_json`, `is_active`) VALUES (?, ?, ?, 1)");
        $stmt->execute(['/branding-agency-in-dubai', 'Explore Related Services', $seedServices]);
    }

    public function down($db)
    {
        $db->exec("DROP TABLE IF EXISTS `related_services`;");
    }
};
