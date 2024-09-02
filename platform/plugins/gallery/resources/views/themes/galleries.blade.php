<section class="section page-intro pt-100 pb-100 bg-cover">
    <div
        class="bg-overlay"
        style="opacity: 0.7"
    ></div>
    <div class="container">
        <h3 class="page-intro__title">{{ __('Galleries') }}</h3>
        {!! Theme::breadcrumb()->render() !!}
    </div>
</section>
<section class="section pt-50 pb-100">
    <div class="container">
        <div class="page-content">
            <div class="gallery gallery--list">
                @if (isset($galleries) && $galleries->isNotEmpty())
                    <div class="gallery-wrap">
                        @foreach ($galleries as $gallery)
                            <article class="gallery-item">
                                <div class="img-wrap">
                                    <a href="{{ $gallery->url }}">
                                        {{ RvMedia::image($gallery->image, $gallery->name, 'medium') }}
                                    </a>
                                </div>
                                <div class="gallery-detail">
                                    <div class="gallery-title">
                                        <a href="{{ $gallery->url }}">{{ $gallery->name }}</a>
                                    </div>
                                    @if (trim($gallery->user->name))
                                        <div class="gallery-author">{{ __('By') }} {{ $gallery->user->name }}</div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
