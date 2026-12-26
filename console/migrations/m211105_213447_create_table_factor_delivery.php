<?php

use yii\db\Migration;

class m211105_213447_create_table_factor_delivery extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%factor_delivery}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'factor_id' => $this->integer(10)->unsigned(),
                'address_id' => $this->integer(10)->unsigned(),
                'delivery_time' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-address_id',
            '{{%factor_delivery}}',
            ['address_id'],
            '{{%address}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-factorId',
            '{{%factor_delivery}}',
            ['factor_id'],
            '{{%factor}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%factor_delivery}}');
    }
}
