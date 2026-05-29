<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary(
            Configuration::instance([
                'cloud' => [
                    'cloud_name' => config('cloudinary.cloud_name'),
                    'api_key'    => config('cloudinary.api_key'),
                    'api_secret' => config('cloudinary.api_secret'),
                ],
                'url' => [
                    'secure' => true,
                ],
            ])
        );
    }

    public function upload($filePath, string $folder): string
    {
        $result = $this->cloudinary->uploadApi()->upload($filePath, [
            'folder'      => 'sarpras-srmp3/' . $folder,
            'curl_options' => [
                CURLOPT_SSL_VERIFYPEER => app()->isProduction(),
                CURLOPT_SSL_VERIFYHOST => app()->isProduction() ? 2 : 0,
            ],
        ]);

        return $result['secure_url'];
    }

    public function delete(string $url): void
    {
        preg_match('/upload\/(?:v\d+\/)?(.+)\.\w+$/', $url, $matches);
        if (!empty($matches[1])) {
            $this->cloudinary->uploadApi()->destroy($matches[1]);
        }
    }
}