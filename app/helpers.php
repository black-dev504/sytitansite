<?php

use Cloudinary\Asset\Image;
use Cloudinary\Asset\Video;
use Cloudinary\Configuration\Configuration;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\UploadedFile;

if (! function_exists('cloudinary_url'))
{
    function cloudinary_url($value, array $transformation = [], bool $bg_auto = false, string $media_type = 'image', bool $is_raw = false): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (! is_array($transformation)) {
            $transformation = ['width' => $transformation];
        }

        if ($bg_auto) {
            $transformation = array_merge($transformation, [
                'crop' => 'pad',
                'background' => 'auto',
            ]);
        }

        Configuration::instance(config('cloudinary.cloud_url'));

        if ($is_raw) {
            return Cloudinary::getUrl($value, [
                'resource_type' => 'raw',
            ]);
        }

        if ($media_type == 'video') {
            return Video::fromParams($value, ['transformation' => [$transformation]]);
        }

        return (string) Image::fromParams($value, ['transformation' => [$transformation]]);
    }
}

if (! function_exists('cloudinary_upload')) {
     function cloudinary_upload(UploadedFile $file, string $unique_id,  $pid='_additional_image_' ,  $folder_name = null, bool $display= false, ):?string
    {
        if (empty($file)) {
            return null;
        }
        $uploadedFile = Cloudinary::uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => $display?
                            'dogs/'. $folder_name:
                            $unique_id. '/'. $folder_name,
                'overwrite' => true,
                'public_id' => $unique_id . ($display? '_display_image' : $pid),
                'use_filename' => true,
                'unique_filename' => false,
                'invalidate' => true,
            ]
        );

        return $uploadedFile['public_id'];
    }
}
