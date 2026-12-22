<?php
// Migration file: 20261222184500_add_monday_item_id_to_enquiries_table.php
return new class {
    public function up($db)
    {
        $cols = $db->query("DESCRIBE `enquiries`")->fetchAll(\PDO::FETCH_COLUMN);
        if (!in_array('monday_item_id', $cols, true)) {
            $db->exec("ALTER TABLE `enquiries` ADD COLUMN `monday_item_id` VARCHAR(64) NULL AFTER `calculator_data`");
        }
    }

    public function down($db)
    {
        $cols = $db->query("DESCRIBE `enquiries`")->fetchAll(\PDO::FETCH_COLUMN);
        if (in_array('monday_item_id', $cols, true)) {
            $db->exec("ALTER TABLE `enquiries` DROP COLUMN `monday_item_id`");
        }
    }
};
