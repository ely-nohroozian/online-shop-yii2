<?php

use yii\db\Migration;

class m211105_213453_create_table_slider_items extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%slider_items}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'slider_id' => $this->integer(10)->unsigned(),
                'link' => $this->string(),
                'title' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-slider_id',
            '{{%slider_items}}',
            ['slider_id'],
            '{{%slider}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%slider_items}}');
    }
}
