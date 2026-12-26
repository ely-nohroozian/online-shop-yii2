<?php

use yii\db\Migration;

class m211105_213450_create_table_product_property_assign extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_property_assign}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'property_id' => $this->integer(10)->unsigned(),
                'property_value_id' => $this->integer(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'is_varient' => $this->boolean()->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-property_name_id-1',
            '{{%product_property_assign}}',
            ['property_id'],
            '{{%property_name}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_ppa_pv',
            '{{%product_property_assign}}',
            ['property_value_id'],
            '{{%property_selective_value}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fkproduct_id',
            '{{%product_property_assign}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_property_assign}}');
    }
}
