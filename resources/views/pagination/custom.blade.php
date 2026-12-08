@if ($paginator->hasPages())
  <nav aria-label="Paginasi" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
    <p class="text-sm text-slate-500">Menampilkan
    <span class="font-medium text-slate-700">{{ $paginator->firstItem() }}</span>
    -
    <span class="font-medium text-slate-700">{{ $paginator->lastItem() }}</span>
    dari
    <span class="font-medium text-slate-700">{{ $paginator->total() }}</span>
    data</p>

    <div class="flex items-center justify-between gap-1 sm:flex-wrap sm:justify-start">
      @if ($paginator->onFirstPage())
        <span
          class="inline-flex h-11 items-center justify-center rounded-lg border border-slate-200 px-2 text-xs text-slate-300 sm:h-9 sm:px-3 sm:text-sm"
        >
          Sebelumnya
        </span>
      @else
        <a
          href="{{ $paginator->previousPageUrl() }}"
          class="inline-flex h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50 sm:h-9 sm:px-3 sm:text-sm"
        >
          Sebelumnya
        </a>
      @endif

      <span class="text-center text-xs font-medium text-slate-600 sm:hidden">
        <span class="sr-only">Halaman</span> {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
      </span>

      @foreach ($elements as $element)
        @if (is_string($element))
          <span class="hidden h-9 w-9 items-center justify-center text-sm text-slate-400 sm:inline-flex"> {{ $element }} </span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span
                aria-current="page"
                class="hidden h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-semibold text-white sm:inline-flex"
              >
                {{ $page }}
              </span>
            @else
              <a
                href="{{ $url }}"
                class="hidden h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-600 transition hover:bg-slate-50 sm:inline-flex"
              >
                {{ $page }}
              </a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a
          href="{{ $paginator->nextPageUrl() }}"
          class="inline-flex h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50 sm:h-9 sm:px-3 sm:text-sm"
        >
          Selanjutnya
        </a>
      @else
        <span
          class="inline-flex h-11 items-center justify-center rounded-lg border border-slate-200 px-2 text-xs text-slate-300 sm:h-9 sm:px-3 sm:text-sm"
        >
          Selanjutnya
        </span>
      @endif
    </div>
  </nav>
@endif
