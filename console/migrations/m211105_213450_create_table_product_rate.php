<?php

use yii\db\Migration;

class m211105_213450_create_table_product_rate extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_rate}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'rate' => $this->boolean(),
                'active' => $this->boolean()->unsigned()->defaultValue('0'),
            ],
            $tableOptions
        );

        $this->createIndex('f_cmnt_uid', '{{%product_rate}}', ['user_id']);
        $this->createIndex('fk_cmnt_pr', '{{%product_rate}}', ['product_id']);

        $this->addForeignKey(
            'product_rate_ibfk_1',
            '{{%product_rate}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'product_rate_ibfk_2',
            '{{%product_rate}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_rate}}');
    }
}
