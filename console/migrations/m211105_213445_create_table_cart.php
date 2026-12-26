<?php

use yii\db\Migration;

class m211105_213445_create_table_cart extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%cart}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'count' => $this->integer(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'price' => $this->integer(10)->unsigned(),
                'factor_id' => $this->integer(10)->unsigned(),
                'items' => $this->text(),
                'discounted_price' => $this->integer(10),
                'properties' => $this->string(),
            ],
            $tableOptions
        );

        $this->createIndex('indexcart_factor_factor_id', '{{%cart}}', ['factor_id']);
        $this->createIndex('idx-user-product_id', '{{%cart}}', ['product_id']);

        $this->addForeignKey(
            'fk-factor-id',
            '{{%cart}}',
            ['factor_id'],
            '{{%factor}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-product_id',
            '{{%cart}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%cart}}');
    }
}
