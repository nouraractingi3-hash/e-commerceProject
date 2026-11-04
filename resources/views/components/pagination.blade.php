@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
    @endphp

    <nav aria-label="Pagination" class="mt-4">
        <div class="custom-pagination">

            {{-- Previous (يسار) --}}
            @if ($paginator->onFirstPage())
                <span class="pg-arrow disabled">&lt;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pg-arrow">&lt;</a>
            @endif

            {{-- Numbers (نص) --}}
            <div class="pg-numbers">
                @if ($start > 1)
                    <a href="{{ $paginator->url(1) }}" class="pg-item">1</a>
                    @if ($start > 2)
                        <span class="pg-dots">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    <a href="{{ $paginator->url($page) }}"
                        class="pg-item {{ $page == $current ? 'active' : '' }}">{{ $page }}</a>
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="pg-dots">...</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" class="pg-item">{{ $last }}</a>
                @endif
            </div>

            {{-- Next (يمين) --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pg-arrow">&gt;</a>
            @else
                <span class="pg-arrow disabled">&gt;</span>
            @endif

        </div>
    </nav>

    <style>
        .custom-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .pg-numbers {
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .pg-item,
        .pg-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 .6rem;
            border: 1.5px solid #dee2e6;
            border-radius: 10px;
            background: #fff;
            color: #343a40;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
        }

        .pg-item:hover,
        .pg-arrow:hover:not(.disabled) {
            border-color: #0d6efd;
            color: #0d6efd;
            background: #f0f6ff;
        }

        .pg-item.active {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 110, 253, .3);
        }

        .pg-arrow.disabled {
            color: #adb5bd;
            background: #f8f9fa;
            cursor: not-allowed;
        }

        .pg-dots {
            color: #adb5bd;
            padding: 0 .2rem;
        }
    </style>
@endif
