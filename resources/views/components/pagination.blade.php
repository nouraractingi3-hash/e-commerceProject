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
            flex-wrap: wrap;
            gap: 1rem;
            color: var(--nav-muted);
            font-size: 14px;
        }

        .pg-numbers {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .pg-item,
        .pg-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 0.6rem;
            font-weight: 600;
            font-family: inherit;
            color: var(--nav-text);
            text-decoration: none;
            background: rgba(255, 255, 255, 0.06);
            border: none;
            border-radius: 12px;
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
            transition: background 0.25s, box-shadow 0.25s, color 0.25s, transform 0.2s;
        }

        .pg-item:hover,
        .pg-arrow:hover:not(.disabled) {
            color: #fff;
            background: rgba(0, 212, 255, 0.1);
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 18px rgba(0, 212, 255, 0.25);
            transform: translateY(-2px);
        }

        .pg-item:focus-visible,
        .pg-arrow:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 2px;
        }

        .pg-item.active {
            color: #fff;
            background: linear-gradient(135deg, var(--nav-primary), var(--nav-accent));
            box-shadow: 0 6px 20px rgba(124, 92, 255, 0.5);
        }

        .pg-item.active:hover {
            box-shadow: 0 8px 26px rgba(255, 78, 205, 0.45);
        }

        .pg-arrow.disabled {
            color: rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.03);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.07);
            cursor: not-allowed;
        }

        .pg-dots {
            padding: 0 0.2rem;
            color: var(--nav-muted);
        }

        @media (max-width: 480px) {
            .custom-pagination {
                justify-content: center;
            }
        }
    </style>
@endif
