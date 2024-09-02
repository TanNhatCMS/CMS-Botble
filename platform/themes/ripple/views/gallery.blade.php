@php 
    Theme::set('no-sidebar', true);
    Theme::set('section-name', $gallery->name) 
@endphp

<article class="gallery post--single">
    <p>
        {{ $gallery->description }}
    </p>
    <div id="list-photo">
        @foreach (gallery_meta_data($gallery) as $image)
            @if ($image)
                <div class="item" data-src="{{ RvMedia::getImageUrl(Arr::get($image, 'img')) }}" data-sub-html="{{ BaseHelper::clean(Arr::get($image, 'description')) }}">
                    <div class="photo-item">
                        <div class="thumb">
                            <a href="{{ RvMedia::getImageUrl(Arr::get($image, 'img')) }}">
                                {{ RvMedia::image(Arr::get($image, 'img'), Arr::get($image, 'description')) }}
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
    <br>
    {!! apply_filters(BASE_FILTER_PUBLIC_COMMENT_AREA, null, $gallery) !!}
</article>
