<?php

use yii\db\Migration;

class m211105_213446_create_table_device_token extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%device_token}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'jwt_token' => $this->text(),
                'device_id' => $this->string(),
                'firebase_token' => $this->string(),
                'status' => $this->boolean()->defaultValue('0'),
                'created_at' => $this->integer(),
                'device_model' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_dvtk_uid',
            '{{%device_token}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%device_token}}');
    }
}
