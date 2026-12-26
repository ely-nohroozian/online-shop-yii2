<?php

use yii\db\Migration;

class m211105_213451_create_table_product_top_product_position extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_top_product_position}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'position' => $this->integer(10),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_top_product_position}}');
    }
}
