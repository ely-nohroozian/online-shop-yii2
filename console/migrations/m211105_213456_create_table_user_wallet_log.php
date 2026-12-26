<?php

use yii\db\Migration;

class m211105_213456_create_table_user_wallet_log extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user_wallet_log}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'type' => $this->tinyInteger()->unsigned(),
                'amount' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%user_wallet_log}}');
    }
}
