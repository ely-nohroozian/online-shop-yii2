<?php

use yii\db\Migration;

class m211105_213452_create_table_settings extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%settings}}',
            [
                'id' => $this->primaryKey()->unsigned(),
                'name' => $this->string(),
                'value' => $this->text(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%settings}}');
    }
}
