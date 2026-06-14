<?php

namespace App\Services;

class ImageService
{
    /**
     * Create thumbnail from image
     */
    public function createThumbnail($sourcePath, $destinationPath, $width = 150, $height = 150)
    {
        if (!file_exists($sourcePath)) {
            return false;
        }
        
        list($originalWidth, $originalHeight, $type) = getimagesize($sourcePath);
        
        // Calculate crop dimensions (center crop for square)
        $cropSize = min($originalWidth, $originalHeight);
        $cropX = ($originalWidth - $cropSize) / 2;
        $cropY = ($originalHeight - $cropSize) / 2;
        
        // Create image resource based on type
        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($sourcePath);
                break;
            case IMAGETYPE_GIF:
                $source = imagecreatefromgif($sourcePath);
                break;
            default:
                return false;
        }
        
        // Create thumbnail
        $thumbnail = imagecreatetruecolor($width, $height);
        
        // Handle transparency for PNG
        if ($type == IMAGETYPE_PNG) {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
            imagefilledrectangle($thumbnail, 0, 0, $width, $height, $transparent);
        }
        
        // Copy and resize
        imagecopyresampled($thumbnail, $source, 0, 0, $cropX, $cropY, $width, $height, $cropSize, $cropSize);
        
        // Save thumbnail
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($thumbnail, $destinationPath, 85);
                break;
            case IMAGETYPE_PNG:
                imagepng($thumbnail, $destinationPath, 8);
                break;
            case IMAGETYPE_GIF:
                imagegif($thumbnail, $destinationPath);
                break;
        }
        
        imagedestroy($source);
        imagedestroy($thumbnail);
        
        return true;
    }
    
    /**
     * Validate image file
     */
    public function validateImage($file, $maxSize = 5242880, $allowedTypes = ['jpg', 'jpeg', 'png'])
    {
        if (!$file->isValid()) {
            return ['valid' => false, 'error' => 'Invalid file'];
        }
        
        if ($file->getSize() > $maxSize) {
            return ['valid' => false, 'error' => 'File size exceeds limit'];
        }
        
        $extension = strtolower($file->getExtension());
        if (!in_array($extension, $allowedTypes)) {
            return ['valid' => false, 'error' => 'Invalid file type'];
        }
        
        return ['valid' => true, 'error' => null];
    }
}