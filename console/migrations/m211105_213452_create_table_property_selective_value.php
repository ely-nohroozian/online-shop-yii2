<?php

use yii\db\Migration;

class m211105_213452_create_table_property_selective_value extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%property_selective_value}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'property_id' => $this->integer(10)->unsigned(),
                'value' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            ' fk_property_name_id',
            '{{%property_selective_value}}',
            ['property_id'],
            '{{%property_name}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%property_selective_value}}');
    }
}
