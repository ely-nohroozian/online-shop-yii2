<?php

use yii\db\Migration;

class m211105_213445_create_table_category extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%category}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'parent_id' => $this->integer(10)->unsigned(),
                'status' => $this->boolean()->unsigned(),
                'collection_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_cat_cat',
            '{{%category}}',
            ['parent_id'],
            '{{%category}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_cat_cltc',
            '{{%category}}',
            ['collection_id'],
            '{{%collection}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%category}}');
    }
}
