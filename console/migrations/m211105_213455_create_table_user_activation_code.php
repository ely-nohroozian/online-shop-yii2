<?php

use yii\db\Migration;

class m211105_213455_create_table_user_activation_code extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user_activation_code}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'activation_code' => $this->integer(10),
                'created_at' => $this->integer(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_act_userid',
            '{{%user_activation_code}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%user_activation_code}}');
    }
}
