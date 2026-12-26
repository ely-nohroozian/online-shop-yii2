<?php

use yii\db\Migration;

class m211105_213449_create_table_product extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%product}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'name' => $this->string(),
                'second_name' => $this->string(),
                'image_id' => $this->integer(10)->unsigned(),
                'shop_id' => $this->integer(10)->unsigned()->notNull()->defaultValue('0'),
                'category_id' => $this->integer(10)->unsigned(),
                'collection_id' => $this->integer(10)->unsigned(),
                'score' => $this->integer(10)->defaultValue('0'),
                'created_at' => $this->integer(10)->unsigned()->notNull(),
                'visit_count' => $this->integer(10)->unsigned()->defaultValue('0'),
                'status' => $this->boolean(),
                'price' => $this->integer(10)->unsigned(),
                'stock' => $this->integer(10)->unsigned(),
                'description' => $this->text(),
                'code' => $this->string(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-image_id',
            '{{%product}}',
            ['image_id'],
            '{{%file}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-p_category_id',
            '{{%product}}',
            ['category_id'],
            '{{%category}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-p_collection_id',
            '{{%product}}',
            ['collection_id'],
            '{{%collection}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk-p_shop_id',
            '{{%product}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down()
    {
        $this->dropTable('{{%product}}');
    }
}
