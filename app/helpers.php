<?php

use Cloudinary\Asset\Image;
use Cloudinary\Asset\Video;
use Cloudinary\Configuration\Configuration;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

if (! function_exists('cloudinary_url')) {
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
