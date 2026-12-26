<?php

use yii\db\Migration;

class m211105_213455_create_table_user_wallet extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user_wallet}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'wallet_amount' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%user_wallet}}');
    }
}
