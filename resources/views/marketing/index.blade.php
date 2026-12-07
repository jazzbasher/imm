@extends('adminlte::page')

@section('title', 'Marketing Upload/Mgmt')

@section('content')


@include('partials.flash-messages')

<section class="content">
    <div class="container-fluid">

       @can('admin')
            <div class="row mb-3">
                <div class="col-12">
                    <a href="{{ route('marketing.create') }}" class="btn btn-warning">
                        + Manage Marketing
                    </a>
                </div>
            </div>
        @endcan

        <div class="row">
            <div class="col-12">
                @if ($marketings->isEmpty())
                    <div class="empty-state">
                        No marketing documents have been uploaded yet.
                    </div>
                @else
                    <div class="pdf-grid">
                        @foreach ($marketings as $marketing)
                            <div class="pdf-card">
                                <a href="{{ route('marketing.view', $marketing) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="thumb-link">
                                    <span class="thumb-status">Loading preview...</span>
                                    <canvas class="pdf-canvas"
                                            data-pdf-url="{{ route('marketing.view', $marketing) }}"></canvas>
                                </a>

                                <div class="pdf-card-body">
                                    <div class="doc-title" title="{{ $marketing->title }}">
                                        {{ $marketing->title }}
                                    </div>
                                    <div class="doc-meta">
                                        {{ $marketing->created_at->format('M j, Y') }}
                                    </div>

                                    <div class="actions">
                                        <a href="{{ route('marketing.view', $marketing) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-secondary">
                                            View
                                        </a>
                                        <a href="{{ route('marketing.download', $marketing) }}"
                                           class="btn btn-primary">
                                            Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@stop

@section('css')
<style>
    .pdf-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.25rem;
        width: 100%;
    }
    .pdf-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .pdf-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .thumb-link {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        text-decoration: none;
    }
    .pdf-canvas {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        display: block;
    }
    .thumb-status {
        position: absolute;
        z-index: 1;
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
    }
    .pdf-card-body {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .doc-title {
        font-weight: 600;
        font-size: 1rem;
        line-height: 1.4;
        color: #1e293b;
        margin-bottom: 0.25rem;
        word-break: break-word;
    }
    .doc-meta {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 1rem;
    }
    .actions {
        margin-top: auto;
        display: flex;
        gap: 0.5rem;
    }
    .actions .btn {
        flex: 1;
        text-align: center;
        padding: 0.45rem 0.75rem;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        border-radius: 5px;
        border: 1px solid transparent;
    }
    .actions .btn-primary {
        background-color: #2563eb;
        color: #ffffff;
    }
    .actions .btn-primary:hover {
        background-color: #1d4ed8;
    }
    .actions .btn-secondary {
        background-color: #ffffff;
        color: #334155;
        border-color: #cbd5e1;
    }
    .actions .btn-secondary:hover {
        background-color: #f1f5f9;
    }
    .empty-state {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        text-align: center;
        color: #64748b;
        padding: 3rem 1rem;
    }
</style>
@stop

      @section('js')
      <script type="module">
    import * as pdfjsLib from "{{ asset('js/pdf.mjs') }}";

    pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('js/pdf.worker.mjs') }}";

    document.querySelectorAll('canvas[data-pdf-url]').forEach(async (canvas) => {
        const pdfUrl = canvas.dataset.pdfUrl?.trim();

        // 1. Skip canvases with missing or empty URLs
        if (!pdfUrl) {
            console.warn('Skipping PDF thumbnail: empty data-pdf-url on canvas', canvas);
            return;
        }

        try {
            // 2. Pass as an explicit { url: ... } object
            const pdf = await pdfjsLib.getDocument({ url: pdfUrl }).promise;
            const page = await pdf.getPage(1);

            const unscaledViewport = page.getViewport({ scale: 1 });
            const viewport = page.getViewport({ scale: 200 / unscaledViewport.width });

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            await page.render({
                canvasContext: canvas.getContext('2d'),
                viewport: viewport
            }).promise;
        } catch (error) {
            console.error(`Failed to render PDF from "${pdfUrl}":`, error);
        }
    });
</script>
    @stop