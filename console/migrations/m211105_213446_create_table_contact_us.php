<?php

use yii\db\Migration;

class m211105_213446_create_table_contact_us extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%contact_us}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'title' => $this->string(),
                'body' => $this->text(),
                'mobile' => $this->string(),
                'created_at' => $this->integer(10)->unsigned(),
                'email' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-c_u_id',
            '{{%contact_us}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%contact_us}}');
    }
}
