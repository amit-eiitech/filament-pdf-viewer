@props([
    'url' => null,
    'path' => null,
    'disk' => 'public',
    'height' => '650px',
    'width' => '100%',
    'title' => 'PDF preview',
    'toolbar' => true,
    'download' => true,
    'openInNewTab' => false,
    'temporaryUrl' => false,
    'temporaryUrlMinutes' => 10,
    'showEmptyState' => true,
])

@php
    $resolvedUrl = \Eii\FilamentPdfViewer\Support\PdfUrl::resolve(
        url: $url,
        path: $path,
        disk: $disk,
        temporaryUrl: (bool) $temporaryUrl,
        temporaryUrlMinutes: (int) $temporaryUrlMinutes,
    );

    $fragment = [];
    if (! $toolbar) {
        $fragment[] = 'toolbar=0';
        $fragment[] = 'navpanes=0';
    }
    if (! $download) {
        $fragment[] = 'download=0';
    }

    $viewerUrl = $resolvedUrl;
    if ($viewerUrl && count($fragment)) {
        $viewerUrl .= '#' . implode('&', $fragment);
    }

    $styleHeight = is_numeric($height) ? "{$height}px" : $height;
    $styleWidth = is_numeric($width) ? "{$width}px" : $width;
@endphp

<div {{ $attributes->class(['eii-pdf-viewer', 'w-full']) }} style="width: 100%;">
    @if ($viewerUrl)
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900"
             style="width: {{ $styleWidth }}; max-width: 100%;">
            <iframe
                src="{{ $viewerUrl }}"
                title="{{ $title }}"
                loading="lazy"
                class="block w-full border-0"
                style="width: 100%; height: {{ $styleHeight }};"
                allow="fullscreen"
            ></iframe>
        </div>

        @if ($openInNewTab)
            <div class="mt-4 flex justify-end" style="margin-top: 1rem;">
                <x-filament::button
                    tag="a"
                    :href="$resolvedUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    color="primary"
                    size="sm"
                    icon="heroicon-o-arrow-top-right-on-square"
                >
                    Open PDF in new tab
                </x-filament::button>
            </div>
        @endif
    @elseif ($showEmptyState)
        <div class="flex items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50 px-4 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400"
             style="height: {{ $styleHeight }};">
            No PDF document available.
        </div>
    @endif
</div>
