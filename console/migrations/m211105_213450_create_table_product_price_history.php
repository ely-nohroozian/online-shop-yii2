<?php

use yii\db\Migration;

class m211105_213450_create_table_product_price_history extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_price_history}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'price' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_prihist',
            '{{%product_price_history}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_price_history}}');
    }
}
