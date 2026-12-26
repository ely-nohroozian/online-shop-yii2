<?php

use yii\db\Migration;

class m211105_213447_create_table_discount_id extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%discount_id}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'discount_id' => $this->integer(10)->unsigned(),
                'model_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-discount_id',
            '{{%discount_id}}',
            ['discount_id'],
            '{{%discount}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%discount_id}}');
    }
}
