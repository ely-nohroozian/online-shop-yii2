<?php

use yii\db\Migration;

class m211105_213451_create_table_product_requested extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_requested}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'description' => $this->text(),
                'created_at' => $this->integer(),
                'admin_description' => $this->text(),
                'active' => $this->boolean()->defaultValue('1'),
                'collection_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_prre_colid',
            '{{%product_requested}}',
            ['collection_id'],
            '{{%collection}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_prreq_uid',
            '{{%product_requested}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_requested}}');
    }
}
