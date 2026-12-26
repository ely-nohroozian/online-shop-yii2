<?php

use yii\db\Migration;

class m211105_213445_create_table_banner_log extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%banner_log}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'banner_id' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_bl_banner',
            '{{%banner_log}}',
            ['banner_id'],
            '{{%banner}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%banner_log}}');
    }
}
