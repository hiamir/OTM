<?php

// app/Support/CustomPathGenerator.php (Updated: Renamed methods to match v11 interface, implemented getPath)
namespace App\Media;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;
use Spatie\MediaLibrary\Support\TemporaryDirectory;

class CustomPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        // Flatten path for original media: /media/{collection}/{id}/{filename} (no model namespace)
        // Adjust 'media' to your preferred base folder if needed
        $collection = $media->collection_name ?: 'default';
        return "media/{$collection}/{$media->id}/{$media->file_name}";
    }

    public function getPathForConversions(Media $media): string
    {
        $collection = $media->collection_name ?: 'default';
        return "media/{$collection}/{$media->id}/conversions";
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        $collection = $media->collection_name ?: 'default';
        return "media/{$collection}/{$media->id}/responsive-images";
    }

    // Optional: If needed for temporary uploads (not part of core interface, but useful)
    public function getPathForTemporaryUploads(string $fileName): string
    {
        return TemporaryDirectory::path($fileName);
    }
}
