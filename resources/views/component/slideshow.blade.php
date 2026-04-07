@php
$slides = App\Models\Slide::where('is_active', true)->orderBy('order')->get();
@endphp

@if($slides->count() > 0)
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($slides as $key => $slide)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" 
                class="{{ $key == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($slides as $key => $slide)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="hero-slide" style="background: linear-gradient(135deg, #6f4e37 0%, #2c1810 100%); height: 500px;">
                <div class="hero-content text-center text-white" style="padding-top: 180px;">
                    <h1 class="display-3 fw-bold">{{ $slide->title }}</h1>
                    <p class="lead fs-3">{{ $slide->subtitle }}</p>
                    @if($slide->button_text && $slide->button_link)
                    <a href="{{ $slide->button_link }}" class="btn btn-light btn-lg mt-3 px-4">
                        <i class="fas fa-arrow-right"></i> {{ $slide->button_text }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@endif