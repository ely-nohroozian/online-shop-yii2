<?php

use yii\db\Migration;

class m211105_213454_create_table_template extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%template}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'fa_title' => $this->string(),
                'status' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%template}}');
    }
}
