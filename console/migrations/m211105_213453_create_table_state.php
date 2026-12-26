<?php

use yii\db\Migration;

class m211105_213453_create_table_state extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%state}}',
            [
                'id' => $this->string(),
                'name' => $this->string(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%state}}');
    }
}
