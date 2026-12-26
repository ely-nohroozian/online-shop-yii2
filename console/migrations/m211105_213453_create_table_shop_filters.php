<?php

use yii\db\Migration;

class m211105_213453_create_table_shop_filters extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%shop_filters}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'shop_id' => $this->integer(10)->unsigned(),
                'property_id' => $this->integer(10)->unsigned(),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk_shopf_pro',
            '{{%shop_filters}}',
            ['property_id'],
            '{{%property_name}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_shopf_shop',
            '{{%shop_filters}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%shop_filters}}');
    }
}
