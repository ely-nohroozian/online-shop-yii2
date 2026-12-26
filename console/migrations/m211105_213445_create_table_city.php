<?php

use yii\db\Migration;

class m211105_213445_create_table_city extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%city}}',
            [
                'id' => $this->string(),
                'state_id' => $this->string(),
                'name' => $this->string(),
            ],
            $tableOptions
        );

        $this->createIndex('id', '{{%city}}', ['id']);
    }

    public function down()
    {
        $this->dropTable('{{%city}}');
    }
}
