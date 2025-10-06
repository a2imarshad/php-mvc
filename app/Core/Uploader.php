<?php

namespace App\Core;

class Uploader
{
    public function upload(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception("Upload error code: ".$file['error']);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $uploadDir = public_path('uploads');

        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = date('Ymd_His').'_'.mt_rand(100000, 999999).'.'.$ext;
        $targetPath = $uploadDir.'/'.$filename;

        if (! move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new \Exception("Failed to save uploaded file.");
        }

        return 'uploads/'.$filename;
    }
}
