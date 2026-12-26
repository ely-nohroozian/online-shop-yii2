<?php

use yii\db\Migration;

class m211105_213448_create_table_group_admins extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%group_admins}}',
            [
                'id' => $this->primaryKey(),
                'group_id' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-g_id',
            '{{%group_admins}}',
            ['group_id'],
            '{{%group}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk_g_u_id',
            '{{%group_admins}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%group_admins}}');
    }
}
