@php
    Theme::set('search-type', 'collection');
@endphp


<div class="collection collection--list">
    @if($taxons->isNotEmpty())
        <div class="taxon-list mb-40">
            @foreach ($taxons as $taxon)
                <span class="d-inline-block">
                    <a class="btn btn--small btn--black" href="{{ $taxon->url }}">{{ $taxon->name }} </a>
                </span>
            @endforeach
        </div>
    @endif
    
    @if ($subjects->isNotEmpty())
        <div class="subject-list grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ($subjects as $subject)
                <article class="subject subject__horizontal mb-40 clearfix">
                    <a
                        class="subject__overlay"
                        href="{{ $subject->url }}"
                        title="{{ $subject->name }}"
                        target="_blank"
                    >
                        <div class="subject__thumbnail">
                            {{ RvMedia::image($subject->image, $subject->name, 'medium') }}
                        </div>
                        <div class="subject__content-wrap">
                            <header class="subject__header">
                                <h3 class="subject__title">
                                    <div class="text-truncate">{{ $subject->name }}</div>
                                </h3>
                            </header>
                            <div class="subject__content p-0">
                                <p class="text-truncate">{{ $subject->description }}</p>
                            </div>
                            <!--<div class="subject__footer">-->
                            <!--    {!! BaseHelper::renderIcon('ti ti-external-link') !!} {{ $subject->website }}-->
                            <!--</div>-->
                        </div>
                    </a>
                    <!--<div class="subject__meta">-->
                    <!--    {!! Theme::partial('collection.subject-meta', compact('subject')) !!}-->
                    <!--</div>-->
                </article>
            @endforeach
        </div>
    @endif
</div>
<div class="page-pagination">
    {!! $subjects->withQueryString()->links() !!}
</div>
