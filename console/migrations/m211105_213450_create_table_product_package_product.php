<?php

use yii\db\Migration;

class m211105_213450_create_table_product_package_product extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product_package_product}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'package_id' => $this->integer(10)->unsigned(),
                'product_id' => $this->integer(10)->unsigned(),
                'description' => $this->text(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_pp_pkid',
            '{{%product_package_product}}',
            ['package_id'],
            '{{%product_package}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_pp_prid',
            '{{%product_package_product}}',
            ['product_id'],
            '{{%product}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product_package_product}}');
    }
}
