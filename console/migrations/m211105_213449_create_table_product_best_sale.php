<?php

use yii\db\Migration;

class m211105_213449_create_table_product_best_sale extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_best_sale}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'order' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-b_p_id',
            '{{%product_best_sale}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_best_sale}}');
    }
}
