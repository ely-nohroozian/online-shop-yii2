<?php

use yii\db\Migration;

class m211105_213447_create_table_file extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%file}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'created_at' => $this->integer(10)->unsigned(),
                'type' => $this->boolean()->unsigned(),
                'collection_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-collection-id',
            '{{%file}}',
            ['collection_id'],
            '{{%collection}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%file}}');
    }
}
