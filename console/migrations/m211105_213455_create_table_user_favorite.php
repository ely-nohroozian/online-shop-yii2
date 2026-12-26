<?php

use yii\db\Migration;

class m211105_213455_create_table_user_favorite extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user_favorite}}',
            [
                'id' => $this->primaryKey(10),
                'product_id' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-p_id_f',
            '{{%user_favorite}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-user_id_f',
            '{{%user_favorite}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%user_favorite}}');
    }
}
