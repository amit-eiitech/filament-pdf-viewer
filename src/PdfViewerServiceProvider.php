<?php

namespace Eii\FilamentPdfViewer;

use Illuminate\Support\ServiceProvider;

class PdfViewerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $viewsPath = __DIR__ . '/../resources/views';

        $this->loadViewsFrom($viewsPath, 'eii-pdf-viewer');

        if (class_exists(\Illuminate\Support\Facades\Blade::class)) {
            \Illuminate\Support\Facades\Blade::anonymousComponentNamespace(
                $viewsPath . '/components',
                'eii-pdf-viewer',
            );
        }
    }
}
