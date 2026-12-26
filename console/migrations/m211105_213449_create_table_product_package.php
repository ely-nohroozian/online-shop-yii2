<?php

use yii\db\Migration;

class m211105_213449_create_table_product_package extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_package}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'price' => $this->decimal(10, 2),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_package}}');
    }
}
