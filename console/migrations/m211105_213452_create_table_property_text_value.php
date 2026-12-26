<?php

use yii\db\Migration;

class m211105_213452_create_table_property_text_value extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%property_text_value}}',
            [
                ' id' => $this->primaryKey(10)->unsigned(),
                'property_id' => $this->integer(10)->unsigned(),
                'value' => $this->text(),
                'product_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-p_id',
            '{{%property_text_value}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-property_name_id23',
            '{{%property_text_value}}',
            ['property_id'],
            '{{%property_name}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%property_text_value}}');
    }
}
