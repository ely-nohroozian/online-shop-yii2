<?php

use yii\db\Migration;

class m211105_213446_create_table_coupon_meta extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%coupon_meta}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'coupon_id' => $this->integer(10)->unsigned(),
                'coupon_key' => $this->string(),
                'coupon_value' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_cop_cp',
            '{{%coupon_meta}}',
            ['coupon_id'],
            '{{%coupon}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%coupon_meta}}');
    }
}
