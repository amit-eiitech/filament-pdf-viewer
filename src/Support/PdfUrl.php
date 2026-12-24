<?php

namespace Eii\FilamentPdfViewer\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

class PdfUrl
{
    /**
     * Resolve a URL from a direct URL or a filesystem path.
     *
     * This helper deliberately does not make private files public. The caller
     * must ensure the resolved URL is accessible to the intended viewer.
     */
    public static function resolve(
        mixed $url = null,
        mixed $path = null,
        string $disk = 'public',
        bool $temporaryUrl = false,
        int $temporaryUrlMinutes = 10,
    ): ?string {
        if (filled($url)) {
            return (string) $url;
        }

        if (! filled($path)) {
            return null;
        }

        try {
            $filesystem = Storage::disk($disk);

            if ($temporaryUrl && method_exists($filesystem, 'temporaryUrl')) {
                return $filesystem->temporaryUrl(
                    (string) $path,
                    now()->addMinutes(max(1, $temporaryUrlMinutes)),
                );
            }

            return $filesystem->url((string) $path);
        } catch (Throwable) {
            return null;
        }
    }
}
