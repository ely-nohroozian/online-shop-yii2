<?php

use yii\db\Migration;

class m211105_213445_create_table_category_property extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%category_property}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'category_id' => $this->integer(10)->unsigned(),
                'property_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-catid',
            '{{%category_property}}',
            ['category_id'],
            '{{%category}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-pname',
            '{{%category_property}}',
            ['property_id'],
            '{{%property_name}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%category_property}}');
    }
}
