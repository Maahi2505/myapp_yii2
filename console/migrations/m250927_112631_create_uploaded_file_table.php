<?php
use yii\db\Migration;

class mXXXXXX_XXXXXX_create_uploaded_file_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('uploaded_file', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'filename' => $this->string(255)->notNull(),
            'original_name' => $this->string(255)->notNull(),
            'file_path' => $this->string(255)->notNull(),
            'file_size' => $this->integer(),
            'file_type' => $this->string(100),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Add foreign key
        $this->addForeignKey(
            'fk-uploaded_file-user_id',
            'uploaded_file',
            'user_id',
            'user',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Add index
        $this->createIndex(
            'idx-uploaded_file-user_id',
            'uploaded_file',
            'user_id'
        );
    }

    public function safeDown()
    {
        $this->dropTable('uploaded_file');
    }
}