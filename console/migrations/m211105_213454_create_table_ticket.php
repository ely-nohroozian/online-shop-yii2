<?php

use yii\db\Migration;

class m211105_213454_create_table_ticket extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%ticket}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'type' => $this->tinyInteger()->unsigned(),
                'title' => $this->string(),
                'status' => $this->tinyInteger()->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_t_user_id',
            '{{%ticket}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%ticket}}');
    }
}
