# Filament PDF Viewer

![Filament PDF Viewer](docs/images/eii-filament-pdf-viewer-banner.png)

[![Latest Version](https://img.shields.io/packagist/v/eii/filament-pdf-viewer.svg?style=flat-square)](https://packagist.org/packages/eii/filament-pdf-viewer)
[![Total Downloads](https://img.shields.io/packagist/dt/eii/filament-pdf-viewer.svg?style=flat-square)](https://packagist.org/packages/eii/filament-pdf-viewer)
[![PHP Version](https://img.shields.io/packagist/php-v/eii/filament-pdf-viewer.svg?style=flat-square)](https://packagist.org/packages/eii/filament-pdf-viewer)
[![License](https://img.shields.io/packagist/l/eii/filament-pdf-viewer.svg?style=flat-square)](https://github.com/amit-eiitech/filament-pdf-viewer/blob/main/LICENSE)
![Filament 5](https://img.shields.io/badge/Filament-5.x-EBB304?style=flat-square)

A lightweight, reusable PDF viewer package for Laravel and Filament v5 applications. Provides a Form field, an Infolist entry, and a standalone Blade component.

## Requirements

- PHP `^8.2`
- Laravel `^11.0 | ^12.0 | ^13.0`
- Filament `^5.0` (`filament/forms`, `filament/infolists`)

## Installation

Install the package via Composer:

```bash
composer require eii/filament-pdf-viewer
```

If you are serving PDFs from Laravel's `public` disk, make sure the storage symlink exists:

```bash
php artisan storage:link
```

## Usage

### 1. Infolist Entry (`PdfViewerEntry`)

Use `PdfViewerEntry` in your Filament Infolist schemas (e.g., on a `ViewRecord` page):

```php
use Eii\FilamentPdfViewer\Infolists\Components\PdfViewerEntry;
use Filament\Schemas\Components\Section;

Section::make('PDF Document')
    ->columnSpanFull()
    ->schema([
        PdfViewerEntry::make('pdf_path')
            ->hiddenLabel()
            ->disk('public')
            ->columnSpanFull()
            ->height('650px')
            ->toolbar(true)
            ->download(false)
            ->openInNewTab(),
    ]);
```

### 2. Form Component (`PdfViewer`)

Use `PdfViewer` in your Filament Form schemas to preview a stored PDF:

```php
use Eii\FilamentPdfViewer\Forms\Components\PdfViewer;

PdfViewer::make('pdf_path')
    ->label('PDF Preview')
    ->disk('public')
    ->columnSpanFull()
    ->height('600px')
    ->openInNewTab();
```

### 3. Blade Component (`<x-eii-pdf-viewer::viewer />`)

You can also use the anonymous Blade component anywhere in your Laravel Blade views:

```blade
<x-eii-pdf-viewer::viewer
    :path="$invoice->pdf_path"
    disk="public"
    height="650px"
    width="100%"
    title="Invoice PDF"
    :toolbar="true"
    :download="true"
    :open-in-new-tab="true"
/>
```

Or pass a direct URL:

```blade
<x-eii-pdf-viewer::viewer
    url="https://example.com/document.pdf"
    height="700px"
    :open-in-new-tab="true"
/>
```

## Available Options

| Method (PHP) / Prop (Blade) | Default | Description |
| --- | --- | --- |
| `fileUrl(?string\|Closure $url)` / `url` | `null` | Direct URL to the PDF file (overrides `path` / `disk`). |
| `disk(string $disk)` / `disk` | `'public'` | Laravel filesystem disk where the PDF is stored. |
| `height(string\|int\|null $height)` / `height` | `'650px'` | Height of the PDF iframe (e.g., `'650px'` or `650`). |
| `width(string\|int\|null $width)` / `width` | `'100%'` | Width of the PDF container (e.g., `'100%'` or `800`). |
| `toolbar(bool\|Closure $condition = true)` / `toolbar` | `true` | Show or hide the browser PDF toolbar (`#toolbar=0&navpanes=0`). |
| `download(bool\|Closure $condition = true)` / `download` | `true` | Append `#download=0` when `false` (browser-dependent). |
| `openInNewTab(bool\|Closure $condition = true)` / `open-in-new-tab` | `false` | Display a Filament primary button to open the PDF in a new tab. |
| `useTemporaryUrl(bool\|Closure $condition = true)` / `temporary-url` | `false` | Generate a temporary signed URL (for S3/private disks). |
| `temporaryUrlLifetime(int\|Closure $minutes)` / `temporary-url-lifetime` | `10` | Expiration time in minutes for temporary URLs. |

## Security

Please review [`SECURITY.md`](SECURITY.md) for vulnerability reporting.

## License

This package is open-sourced software licensed under the [MIT License](LICENSE).

---

<img src="https://github.com/amit-eiitech.png" alt="Alt text" width="56">

**Developed and maintained by [Amit Haldar](https://github.com/amit-eiitech)**

From [Eii Tech Solutions](https://eiitechsolutions.com)

If you find this package useful, consider giving it a ⭐ on [GitHub](https://github.com/amit-eiitech/filament-pdf-viewer)!
