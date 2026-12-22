<?php
// Migration file: 20261222131000_update_blogs_unique_slug_with_is_arabic.php
return new class {
    public function up($db)
    {
        $indexes = $db->query("SHOW INDEX FROM `blogs` WHERE Key_name = 'slug'")->fetchAll(\PDO::FETCH_ASSOC);
        if (!empty($indexes)) {
            $db->exec("ALTER TABLE `blogs` DROP INDEX `slug`");
        }

        $composite = $db->query("SHOW INDEX FROM `blogs` WHERE Key_name = 'idx_blogs_slug_arabic'")->fetchAll(\PDO::FETCH_ASSOC);
        if (empty($composite)) {
            $db->exec("ALTER TABLE `blogs` ADD UNIQUE KEY `idx_blogs_slug_arabic` (`slug`, `is_arabic`)");
        }
    }

    public function down($db)
    {
        $composite = $db->query("SHOW INDEX FROM `blogs` WHERE Key_name = 'idx_blogs_slug_arabic'")->fetchAll(\PDO::FETCH_ASSOC);
        if (!empty($composite)) {
            $db->exec("ALTER TABLE `blogs` DROP INDEX `idx_blogs_slug_arabic`");
        }

        $indexes = $db->query("SHOW INDEX FROM `blogs` WHERE Key_name = 'slug'")->fetchAll(\PDO::FETCH_ASSOC);
        if (empty($indexes)) {
            $db->exec("ALTER TABLE `blogs` ADD UNIQUE KEY `slug` (`slug`)");
        }
    }
};
