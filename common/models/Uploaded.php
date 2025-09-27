<?php
namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * @property int $id
 * @property int $user_id
 * @property string $filename
 * @property string $original_name
 * @property string $file_path
 * @property int $file_size
 * @property string $file_type
 * @property string $created_at
 * @property string $updated_at
 */
class UploadedFile extends ActiveRecord
{
    public $file;

    public static function tableName()
    {
        return 'uploaded_file';
    }

    public function rules()
    {
        return [
            [['file'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg, pdf, doc, docx, txt'],
            [['user_id'], 'integer'],
            [['filename', 'original_name', 'file_path', 'file_type'], 'string', 'max' => 255],
            [['file_size'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'file' => 'Choose File',
            'original_name' => 'File Name',
            'file_size' => 'File Size',
            'file_type' => 'File Type',
            'created_at' => 'Uploaded At',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function upload()
    {
        if ($this->validate()) {
            // Create uploads directory if not exists
            $uploadPath = Yii::getAlias('@frontend/web/uploads/');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate unique filename
            $this->original_name = $this->file->baseName . '.' . $this->file->extension;
            $this->filename = Yii::$app->security->generateRandomString() . '.' . $this->file->extension;
            $this->file_path = 'uploads/' . $this->filename;
            $this->file_size = $this->file->size;
            $this->file_type = $this->file->type;
            $this->user_id = Yii::$app->user->id;

            if ($this->file->saveAs($uploadPath . $this->filename)) {
                return $this->save();
            }
        }
        return false;
    }

    public function getFileUrl()
    {
        return Yii::$app->request->baseUrl . '/' . $this->file_path;
    }

    public function getFileSizeFormatted()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}