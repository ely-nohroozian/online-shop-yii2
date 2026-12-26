<?php

use yii\db\Migration;

class m211105_213450_create_table_product_related extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_related}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'related_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->createIndex('fk_repr_prid2', '{{%product_related}}', ['related_id']);

        $this->addForeignKey(
            'fk_repr_prid',
            '{{%product_related}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_related}}');
    }
}
