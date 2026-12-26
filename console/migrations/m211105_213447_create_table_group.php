<?php

use yii\db\Migration;

class m211105_213447_create_table_group extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%group}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'status' => $this->boolean(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%group}}');
    }
}
