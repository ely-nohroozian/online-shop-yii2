<?php

use yii\db\Migration;

class m211105_213451_create_table_property_name extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%property_name}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'type' => $this->boolean()->unsigned()->comment('1 : selective  (color) 0 :text (desc)  2 : color'),
                'shop_id' => $this->integer(10)->unsigned()->defaultValue('0')->comment('default 0 us'),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-shop-id2',
            '{{%property_name}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%property_name}}');
    }
}
