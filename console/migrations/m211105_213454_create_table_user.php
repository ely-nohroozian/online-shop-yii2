<?php

use yii\db\Migration;

class m211105_213454_create_table_user extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%user}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'username' => $this->string()->notNull(),
                'name' => $this->string(32),
                'family' => $this->string(32),
                'mobile' => $this->char(11),
                'role' => $this->boolean()->unsigned()->notNull()->defaultValue('2'),
                'auth_key' => $this->string(32)->defaultValue(''),
                'password_hash' => $this->string(),
                'password_reset_token' => $this->string(),
                'email' => $this->string(),
                'status' => $this->boolean()->notNull()->defaultValue('1'),
                'created_at' => $this->integer(10)->unsigned(),
                'updated_at' => $this->integer(10)->unsigned(),
                'image_id' => $this->integer(10)->unsigned(),
                'activation_code' => $this->integer(10)->unsigned(),
                'national_code' => $this->string(16),
                'access_token' => $this->string(),
                'expire_at' => $this->integer(),
                'gender' => $this->boolean(),
                'wallet_amount' => $this->string(),
            ],
            $tableOptions
        );

        $this->createIndex('password_reset_token', '{{%user}}', ['password_reset_token'], true);
        $this->createIndex('username', '{{%user}}', ['username'], true);

        $this->addForeignKey(
            'fk-image-id',
            '{{%user}}',
            ['image_id'],
            '{{%file}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%user}}');
    }
}
