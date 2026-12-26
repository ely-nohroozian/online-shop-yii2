<?php

use yii\db\Migration;

class m211105_213449_create_table_product_comments extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_comments}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'user_id' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'comment' => $this->text(),
                'reply_id' => $this->integer(10)->unsigned(),
                'active' => $this->boolean()->unsigned()->defaultValue('0'),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'f_cmnt_uid',
            '{{%product_comments}}',
            ['user_id'],
            '{{%user}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_cmnt_pr',
            '{{%product_comments}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_cmnt_rp',
            '{{%product_comments}}',
            ['reply_id'],
            '{{%product_comments}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_comments}}');
    }
}
