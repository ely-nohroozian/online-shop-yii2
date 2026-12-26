<?php

use yii\db\Migration;

class m211105_213453_create_table_shop_category extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%shop_category}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'category_id' => $this->integer(10)->unsigned()->notNull(),
                'shop_id' => $this->integer(10)->unsigned()->notNull(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-category-id',
            '{{%shop_category}}',
            ['category_id'],
            '{{%category}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-shop-id',
            '{{%shop_category}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%shop_category}}');
    }
}
