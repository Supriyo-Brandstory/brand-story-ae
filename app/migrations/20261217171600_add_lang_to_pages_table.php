<?php
// Migration file: 20261217171600_add_lang_to_pages_table.php
return new class {
    public function up($db)
    {
        $cols = $db->query("DESCRIBE `pages`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('lang', $cols)) {
            $db->exec("ALTER TABLE `pages` ADD COLUMN `lang` VARCHAR(10) NOT NULL DEFAULT 'en' AFTER `slug`, ADD INDEX `idx_pages_lang` (`lang`);");
        }
    }

    public function down($db)
    {
        $cols = $db->query("DESCRIBE `pages`")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('lang', $cols)) {
            $db->exec("ALTER TABLE `pages` DROP INDEX `idx_pages_lang`, DROP COLUMN `lang`;");
        }
    }
};
