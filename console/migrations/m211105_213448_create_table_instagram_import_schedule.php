<?php

use yii\db\Migration;

class m211105_213448_create_table_instagram_import_schedule extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%instagram_import_schedule}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'shop_id' => $this->integer(10)->unsigned(),
                'media_id' => $this->bigInteger(),
                'status' => $this->boolean()->defaultValue('0'),
            ],
            $tableOptions
        );

        $this->addForeignKey(
            'fk-inst-im-uid',
            '{{%instagram_import_schedule}}',
            ['shop_id'],
            '{{%shop}}',
            ['id'],
            'CASCADE',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('{{%instagram_import_schedule}}');
    }
}
