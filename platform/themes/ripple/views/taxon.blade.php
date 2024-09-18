@php
    Theme::set('no-sidebar', true);
    Theme::set('section-name', $taxon->name);
    Theme::set('search-type', 'collection');
@endphp

@if ($subjects->isNotEmpty())
    <div class="taxons subject-list grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach ($subjects->loadMissing('author') as $subject)
            <article class="subject subject__horizontal mb-40 clearfix">
                <a href="{{ $subject->url }}" title="{{ $subject->name }}" class="subject__overlay" target="_blank">
                    <div class="subject__thumbnail">
                        {{ RvMedia::image($subject->image, $subject->name, 'medium') }}
                    </div>
                    <div class="subject__content-wrap">
                        <header class="subject__header">
                            <h3 class="subject__title">
                                <div class="text-truncate">{{ $subject->name }}</div>
                            </h3>
                        </header>
                        <div class="subject__content">
                            <p class="text-truncate">{{ $subject->description }}</p>
                        </div>
                    </div>
                </a>
            </article>
        @endforeach
    </div>
    <div class="page-pagination text-right">
        {!! $subjects->links() !!}
    </div>
@else
    <div class="alert alert-warning">
        <p class="mb-0">{{ __('There is no data to display!') }}</p>
    </div>
@endif
