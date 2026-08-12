@if ($paginator->hasPages())
    <nav class="flex items-center justify-between" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="btn-secondary opacity-50 cursor-not-allowed pointer-events-none">{!! __('pagination.previous') !!}</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn-secondary">{!! __('pagination.previous') !!}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn-primary ml-3">{!! __('pagination.next') !!}</a>
            @else
                <span class="btn-primary ml-3 opacity-50 cursor-not-allowed pointer-events-none">{!! __('pagination.next') !!}</span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-700 leading-5">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-extrabold text-slate-900">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-extrabold text-slate-900">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-extrabold text-slate-900">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rtl:flex-row-reverse shadow-sm rounded-xl">
                    <span>
                        @if ($paginator->onFirstPage())
                            <span class="inline-flex items-center px-3 py-2.5 text-sm font-semibold text-slate-400 bg-slate-50 cursor-default rounded-l-xl border border-slate-200" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-3 py-2.5 text-sm font-semibold text-slate-500 bg-white hover:text-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300 transition rounded-l-xl border border-slate-200 hover:border-brand-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </a>
                        @endif
                    </span>

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-slate-500 bg-white border-x border-slate-200 cursor-default select-none">{{ $element }}</span>
                            </span>
                        @endif
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="inline-flex items-center px-4 py-2.5 text-sm font-bold text-white bg-nusalocal-gradient border-x border-brand-600 cursor-default select-none">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white hover:text-brand-700 hover:bg-brand-50 border-x border-slate-200 hover:border-brand-100 transition focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-300">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    <span>
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-3 py-2.5 text-sm font-semibold text-slate-500 bg-white hover:text-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-300 transition rounded-r-xl border border-slate-200 hover:border-brand-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                            </a>
                        @else
                            <span class="inline-flex items-center px-3 py-2.5 text-sm font-semibold text-slate-400 bg-slate-50 cursor-default rounded-r-xl border border-slate-200" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                            </span>
                        @endif
                    </span>
                </span>
            </div>
        </div>
    </nav>
@endif
