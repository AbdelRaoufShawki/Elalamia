@extends('layouts.app')

@section('title','El-Alamia')


@section('content')
 <!-- Hero Slider -->
    <div class="single_slider">
        <img src="images/WhatsApp Image 2026-01-01 at 10.55.42 AM.jpeg" alt="Banner" onerror="this.src='https://via.placeholder.com/1920x600?text=Precision+Engineering+Excellence'">
    </div>

    <!-- Features -->
    <section class="professional_builder">
        <div class="container">
            <div class="builder_all">
                <div class="builder">
                    <i class="fa fa-low-vision"></i>
                    <h4>{{ __('home.Our Vision') }}</h4>
                    <p>{{ __('home.Our products are exported to East countries, Middle East, Africa and Europe with global quality.') }}</p>
                    <a href="{{ route('vision') }}" class="detll">{{ __('home.Read More') }}</a>
                </div>
                <div class="builder">
                    <i class="fa fa-newspaper-o"></i>
                    <h4>{{ __('home.Our Mission') }}</h4>
                    <p>{{ __('home.Upgrading our products to international standards to ensure total customer satisfaction.') }}</p>
                    <a href="{{ route('mision') }}" class="detll">{{ __('home.Read More') }}</a>
                </div>
                <div class="builder">
                    <i class="fa fa-history"></i>
                    <h4>{{ __('home.Our History') }}</h4>
                    <p>{{ __('home.Established in 2004, leading the field in feeding industries for electrical appliances in Egypt.') }}</p>
                    <a href="{{ route('history') }}" class="detll">{{ __('home.Read More') }}</a>
                </div>
                <div class="builder">
                    <i class="fa fa-thumbs-up"></i>
                    <h4>{{ __('home.Factory Equipments') }}</h4>
                    <p>{{ __('home.Empowering global manufacturing with high-performance engineering equipment. Precision, reliability, and innovation in every machine.') }}</p>
                    <a href="{{ route('factory') }}" class="detll">{{ __('home.Read More') }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Fields of Business (8 Items Grid) -->
    <section class="onal-fix-section">
        <div class="onal-fix-container container">
            <h2 class="onal-fix-title">{{ __('home.Fields of Business') }}</h2>
            <div class="onal-fix-grid">
        @foreach ($fildes as $fildes)
                <div class="onal-fix-item">
                    <a href="{{ route('show_filde',$fildes->id) }}">
                    <div class="onal-fix-img-box">
                        <img src="{{ asset($fildes->image) }}" alt="Field">
                    </div>
                    <div class="onal-fix-content">
                        <h3> {{ $fildes->title[app()->getLocale()] ?? $fildes->title['en'] }}</h3>
                        <p> {{ $fildes->details[app()->getLocale()] ?? $fildes->details['en'] }}</p>
                    </div>
                    </a>
                </div>
            @endforeach
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section class="about_us_area">
        <div class="container">
            <div class="about_row">
                <div class="who_we_area">
                    <div class="subtittle">
                        <h2>{{ __('home.WELCOME TO EL-ALAMIA') }}</h2>
                    </div>
                    <p>{{ __('home.The company aims to provide its products with a high level of quality that depends on the training and increase the awareness of the employees to satisfy the customer and achieve the goal of excellence in the industry of feeding components for global brands.') }}</p>
                    <a href="{{ route('about') }}" class="button_all">{{ __('home.Learn More About Us') }}</a>
                </div>
                <div class="about_client">
                    <div style="background: #f8f9fa; padding: 40px; border-radius: 15px; border: 1px dashed #ccc; text-align: center;">
                        <i class="fa fa-file-pdf-o" style="font-size: 50px; color: var(--primary-color); margin-bottom: 15px;"></i>
                        <p style="margin-bottom: 10px; font-weight: 600;">{{ __('home.Corporate Profile 2026') }}</p>
                        <a href="{{ asset('images/elalamia_book.pdf') }}" style="color: var(--primary-color); text-decoration: none; font-weight: bold;" target="__blank">{{ __('home.Download PDF') }} <i class="fa fa-download"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Partners Slider -->
    <section class="partners">
        <div class="container">
            <h2 style="font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">{{ __('home.Our Trusted Partners') }}</h2>
            <div class="slider">
                <div class="slide-track">
                    <img src="{{ asset('images/bticino.png') }}" alt="Partner">
                    <img src="{{ asset('images/ciltak.png') }}" alt="Partner">
                    <img src="{{ asset('images/electrolux.png') }}" alt="Partner">
                    <img src="{{ asset('images/elsewedy.png') }}" alt="Partner">
                    <img src="{{ asset('images/fresh.png') }}" alt="Partner">
                    <!-- Duplicate for loop -->
                    <img src="{{ asset('images/k.png') }}" alt="Partner">
                    <img src="{{ asset('images/miraco.png')}}" alt="Partner">
                    <img src="{{ asset('images/Midea-logo.webp') }}" alt="Partner">
                    <img src="{{ asset('images/elaraby.jpg')}}" alt="Partner">
                </div>
            </div>
        </div>
    </section>

    @endsection
