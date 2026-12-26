<?php

use yii\db\Migration;

class m211105_213444_create_table_address extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%address}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'postalcode' => $this->string(10),
                'city_id' => $this->string(),
                'address' => $this->string(),
                'user_id' => $this->integer(10)->unsigned(),
                'phone' => $this->string(),
                'receiver' => $this->string(),
                'point' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-cityId',
            '{{%address}}',
            ['city_id'],
            '{{%city}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-userId',
            '{{%address}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%address}}');
    }
}
