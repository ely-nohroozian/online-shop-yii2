<?php

use yii\db\Migration;

class m211105_213446_create_table_coupon extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%coupon}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'title' => $this->string(),
                'code' => $this->string(),
                'description' => $this->text(),
                'discount_type' => $this->boolean(),
                'amount' => $this->integer(10)->unsigned(),
                'free_delivery' => $this->tinyInteger()->unsigned(),
                'started_at' => $this->integer(10)->unsigned(),
                'created_at' => $this->integer(10)->unsigned(),
                'expired_at' => $this->integer(10)->unsigned(),
                'minimum_amount' => $this->integer(10)->unsigned(),
                'maximum_amount' => $this->integer(10)->unsigned(),
                'individual_use' => $this->tinyInteger()->unsigned(),
                'exclude_sale_items' => $this->tinyInteger()->unsigned(),
                'products' => $this->text(),
                'exclude_products' => $this->text(),
                'categories' => $this->text(),
                'exclude_categories' => $this->text(),
                'users' => $this->text(),
                'usage_limit' => $this->integer(10)->unsigned(),
                'usage_limit_per_user' => $this->integer(10)->unsigned(),
                'status' => $this->tinyInteger()->unsigned(),
                'first_buy' => $this->boolean()->defaultValue('0'),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%coupon}}');
    }
}
