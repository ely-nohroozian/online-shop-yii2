<?php

use yii\db\Migration;

class m211105_213446_create_table_discount extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%discount}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'shop_id' => $this->integer(10)->unsigned(),
                'type' => $this->integer(10)->unsigned(),
                'isPercentage' => $this->boolean(),
                'created_at' => $this->integer(10)->unsigned(),
                'expired_at' => $this->integer(10)->unsigned(),
                'amount' => $this->integer(10)->unsigned(),
                'status' => $this->integer(10)->unsigned(),
                'first_buy' => $this->boolean(),
                'code' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-shop_id',
            '{{%discount}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%discount}}');
    }
}
