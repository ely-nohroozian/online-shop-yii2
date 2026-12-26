<?php

use yii\db\Migration;

class m211105_213446_create_table_collection extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%collection}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'created_at' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%collection}}');
    }
}
