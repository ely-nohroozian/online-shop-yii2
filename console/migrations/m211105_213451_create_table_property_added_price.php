<?php

use yii\db\Migration;

class m211105_213451_create_table_property_added_price extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%property_added_price}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'property_assign_id' => $this->integer(10)->unsigned(),
                'new_price' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fkproperty_assign_id',
            '{{%property_added_price}}',
            ['property_assign_id'],
            '{{%product_property_assign}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%property_added_price}}');
    }
}
