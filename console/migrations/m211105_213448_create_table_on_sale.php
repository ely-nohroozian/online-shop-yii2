<?php

use yii\db\Migration;

class m211105_213448_create_table_on_sale extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%on_sale}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'discount_type' => $this->tinyInteger()->unsigned(),
                'discount_amount' => $this->integer(10)->unsigned(),
                'started_at' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'expired_at' => $this->integer(10)->unsigned(),
                'status' => $this->tinyInteger()->unsigned(),
                'title' => $this->string(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%on_sale}}');
    }
}
