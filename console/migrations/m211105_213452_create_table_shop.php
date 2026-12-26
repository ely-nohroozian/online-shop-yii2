<?php

use yii\db\Migration;

class m211105_213452_create_table_shop extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%shop}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'user_id' => $this->integer(10)->unsigned(),
                'address' => $this->string(),
                'insta_link' => $this->string(),
                'telegram_link' => $this->string(),
                'phone' => $this->string(),
                'city_id' => $this->integer(10)->unsigned(),
                'description' => $this->text(),
                'status' => $this->smallInteger(1),
                'template_id' => $this->integer(10)->unsigned(),
                'url' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-template-id',
            '{{%shop}}',
            ['template_id'],
            '{{%template}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-user_id',
            '{{%shop}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%shop}}');
    }
}
