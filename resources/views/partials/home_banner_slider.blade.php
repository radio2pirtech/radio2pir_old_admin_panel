<!-- myCarousel start -->
<div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Wrapper for slides -->
    <div class="carousel-inner">
        @foreach($banners as $index => $banner)
            <div class="item main_carousel_outer {{ $index === 0 ? 'active' : '' }}">
                <img src="{{ $banner->image_with_url }}" alt="{{ $banner->title ?? ($page->store_name ?? 'Radio 2 PI R') }}" style="width:100%; height: 450px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ asset('images/store_images/radio_image7.webp') }}';">
                @if($banner->title || $banner->subtitle || $banner->button_text)
                    <div class="carousel-caption">
                        @if($banner->title)
                            <h3>{{ $banner->title }}</h3>
                        @endif
                        @if($banner->subtitle)
                            <p>{{ $banner->subtitle }}</p>
                        @endif
                        @if($banner->button_text)
                            @if($banner->button_link)
                                <a href="{{ $banner->button_link }}" target="_blank" rel="noopener noreferrer">
                                    <button type="button">{{ $banner->button_text }}</button>
                                </a>
                            @else
                                <button type="button" data-toggle="modal" data-target="#exampleModal">{{ $banner->button_text }}</button>
                            @endif
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    @if($banners->count() > 1)
        <!-- Left and right controls -->
        <a class="left carousel-control" href="#myCarousel" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="#myCarousel" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right"></span>
            <span class="sr-only">Next</span>
        </a>
    @endif
</div>
<!-- myCarousel end -->
