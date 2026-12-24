<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <x-eii-pdf-viewer::viewer
        :url="$pdfViewer['url']"
        :height="$pdfViewer['height']"
        :width="$pdfViewer['width']"
        :title="$pdfViewer['title']"
        :toolbar="$pdfViewer['toolbar']"
        :download="$pdfViewer['download']"
        :open-in-new-tab="$pdfViewer['openInNewTab']"
    />
</x-dynamic-component>
