<?php

namespace Core;

class Uploader
{
    private array $config;

    public function __construct()
    {
        $this->config = config('app.upload');
    }

    public function upload(array $file, string $folder = ''): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload failed'];
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (! in_array($extension, $this->config['allowed_extensions'])) {
            return ['success' => false, 'message' => 'File type not allowed'];
        }

        if ($file['size'] > $this->config['max_size']) {
            return ['success' => false, 'message' => 'File size too large'];
        }

        $uploadDir = config('app.paths.uploads');
        if ($folder) {
            $uploadDir .= '/'.trim($folder, '/');
        }

        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = time().'_'.uniqid().'.'.$extension;
        $destination = $uploadDir.'/'.$filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $destination,
                'url' => asset("uploads/{$folder}/{$filename}")
            ];
        }

        return ['success' => false, 'message' => 'Failed to save file'];
    }

    public function validateFile(array $file): array
    {
        $errors = [];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload failed';
            return $errors;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (! in_array($extension, $this->config['allowed_extensions'])) {
            $errors[] = 'File type not allowed. Allowed: '.implode(', ', $this->config['allowed_extensions']);
        }

        if ($file['size'] > $this->config['max_size']) {
            $errors[] = 'File size too large. Max: '.($this->config['max_size'] / 1024 / 1024).'MB';
        }

        return $errors;
    }
}