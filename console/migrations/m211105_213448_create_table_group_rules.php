<?php

use yii\db\Migration;

class m211105_213448_create_table_group_rules extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%group_rules}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'path' => $this->string(),
                'group_id' => $this->integer(10)->unsigned(),
                'status' => $this->boolean(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_g_g_id',
            '{{%group_rules}}',
            ['group_id'],
            '{{%group}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%group_rules}}');
    }
}
