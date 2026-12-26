<?php

use yii\db\Migration;

class m211105_213444_create_table_banner extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%banner}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'start_date' => $this->integer()->unsigned(),
                'end_date' => $this->integer()->unsigned(),
                'active' => $this->boolean()->defaultValue('0'),
                'position' => $this->string(),
                'url' => $this->string(),
                'collection_id' => $this->string(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%banner}}');
    }
}
