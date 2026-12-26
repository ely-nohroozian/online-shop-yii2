<?php

use yii\db\Migration;

class m211105_213447_create_table_factor extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%factor}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'status' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'price' => $this->integer(10)->unsigned(),
                'discounted_price' => $this->integer(10)->unsigned(),
                'delivery_price' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10),
                'updated_at' => $this->integer(10),
                'shop_id' => $this->integer(10)->unsigned(),
                'payment_type' => $this->integer(1)->defaultValue('0'),
                'coupon_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->createIndex('idx-factor-user_id', '{{%factor}}', ['user_id']);

        $this->addForeignKey(
            'fk-fc-spid',
            '{{%factor}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_fc_cpid',
            '{{%factor}}',
            ['coupon_id'],
            '{{%coupon}}',
            ['id'],
            'NO ACTION',
            'NO ACTION'
        );
        $this->addForeignKey(
            'fk_fu-uid',
            '{{%factor}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%factor}}');
    }
}
