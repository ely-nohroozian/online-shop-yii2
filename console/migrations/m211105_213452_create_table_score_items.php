<?php

use yii\db\Migration;

class m211105_213452_create_table_score_items extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable(
            '{{%score_items}}',
            [
                'id' => $this->primaryKey(10)->unsigned(),
                'key' => $this->string(),
                'value' => $this->string(),
                'status' => $this->boolean(),
            ],
            $tableOptions
        );
    }

    public function down()
    {
        $this->dropTable('{{%score_items}}');
    }
}
