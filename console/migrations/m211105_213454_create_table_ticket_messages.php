<?php

use yii\db\Migration;

class m211105_213454_create_table_ticket_messages extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%ticket_messages}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'ticket_id' => $this->integer(10)->unsigned(),
                'message' => $this->string(),
                'created_at' => $this->integer(10)->unsigned(),
                'is_seen' => $this->boolean(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_t_id',
            '{{%ticket_messages}}',
            ['ticket_id'],
            '{{%ticket}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%ticket_messages}}');
    }
}
