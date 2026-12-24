<?php

namespace Eii\FilamentPdfViewer\Forms\Components;

use Eii\FilamentPdfViewer\Support\PdfUrl;
use Filament\Forms\Components\Field;

class PdfViewer extends Field
{
    protected string $view = 'eii-pdf-viewer::forms.components.pdf-viewer';

    protected string|\Closure|null $fileUrl = null;

    protected string $disk = 'public';

    protected string|int|null $viewerHeight = '650px';

    protected string|int|null $viewerWidth = '100%';

    protected bool|\Closure $showToolbar = true;

    protected bool|\Closure $allowDownload = true;

    protected bool|\Closure $showOpenInNewTab = false;

    protected bool|\Closure $useTemporaryUrl = false;

    protected int|\Closure $temporaryUrlLifetime = 10;

    public function fileUrl(string|\Closure|null $url): static
    {
        $this->fileUrl = $url;

        return $this;
    }

    public function disk(string $disk): static
    {
        $this->disk = $disk;

        return $this;
    }

    public function height(string|int|null $height): static
    {
        $this->viewerHeight = $height;

        return $this;
    }

    public function width(string|int|null $width): static
    {
        $this->viewerWidth = $width;

        return $this;
    }

    public function toolbar(bool|\Closure $condition = true): static
    {
        $this->showToolbar = $condition;

        return $this;
    }

    public function download(bool|\Closure $condition = true): static
    {
        $this->allowDownload = $condition;

        return $this;
    }

    public function openInNewTab(bool|\Closure $condition = true): static
    {
        $this->showOpenInNewTab = $condition;

        return $this;
    }

    public function temporaryUrl(bool|\Closure $condition = true): static
    {
        $this->useTemporaryUrl = $condition;

        return $this;
    }

    public function temporaryUrlMinutes(int|\Closure $minutes): static
    {
        $this->temporaryUrlLifetime = $minutes;

        return $this;
    }

    public function getViewData(): array
    {
        $data = parent::getViewData();

        $path = $this->getState();
        $directUrl = $this->evaluate($this->fileUrl);

        $data['pdfViewer'] = [
            'url' => PdfUrl::resolve(
                url: $directUrl,
                path: $path,
                disk: $this->disk,
                temporaryUrl: (bool) $this->evaluate($this->useTemporaryUrl),
                temporaryUrlMinutes: (int) $this->evaluate($this->temporaryUrlLifetime),
            ),
            'height' => $this->evaluate($this->viewerHeight),
            'width' => $this->evaluate($this->viewerWidth),
            'toolbar' => (bool) $this->evaluate($this->showToolbar),
            'download' => (bool) $this->evaluate($this->allowDownload),
            'openInNewTab' => (bool) $this->evaluate($this->showOpenInNewTab),
            'title' => $this->getLabel() ?? 'PDF preview',
        ];

        return $data;
    }

    public function isDehydrated(): bool
    {
        return false;
    }
}
