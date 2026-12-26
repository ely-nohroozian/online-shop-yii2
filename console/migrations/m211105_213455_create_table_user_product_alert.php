<?php

use yii\db\Migration;

class m211105_213455_create_table_user_product_alert extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user_product_alert}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'active' => $this->boolean()->unsigned()->defaultValue('0'),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_pralrt_pr',
            '{{%user_product_alert}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_pralrt_uid',
            '{{%user_product_alert}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%user_product_alert}}');
    }
}
