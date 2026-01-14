@extends('layouts.app')

@section('title','History')

@section('content')

    <!-- History Section -->
    <section id="about" class="section-padding bg-gray">
        <div class="container-max">
            <div class="flex-row">
                <div class="flex-1">
                    <h1 class="badge">{{ __('mvhf.About the company') }}</h1>
                    <p class="text-lg">
                        {{ __('mvhf.El-Alamia Company was established For advanced engineering industries in 2004. El-Alamia Company is one of the leading companies in the field of feeding industries for the electrical appliances industry in Egypt.') }}
                    </p>
                    <p class="text-lg italic">
                        {{ __('mvhf.The company works in the manufacture of sheet metal parts for heaters, refrigerators, gas stoves, microwaves, and washing machines. El-Alamia Company is one of the companies that feed the automotive industry in Egypt.') }}
                    </p>
                </div>
                <div class="flex-1">
                    <div class="image-placeholder">
                        <!-- Replace with your actual logo path -->
                        <img src="{{ asset('images/logo (1).png') }}" alt="Company Logo" onerror="this.parentElement.innerHTML='<span style=\'color:#996515; font-size:2rem; font-weight:bold\'>LOGO</span>'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ISO Certifications Section -->
    <section class="section-padding" style="background-color: white;">
        <div class="container-max">
            <div class="text-center mb-16">
                <h2 class="serif-font" style="font-size: 2.5rem; margin-bottom: 1rem;">{{ __('mvhf.Our commitment to global quality') }}</h2>
                <p style="color: #6b7280; max-width: 800px; margin: 0 auto;">
                    {{ __('mvhf.The company has ISO 9001:2008 and has been updated to ISO 9001:2015. The company also complies with the requirements of ISO 14001:2002 and Occupational Safety and Health System requirements OHSAS 18001:2007.') }}
                </p>
            </div>

            <div class="iso-grid">
                <!-- Certificate 1 -->
                <div class="card-iso">
                    <div class="icon-circle">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    </div>
                    <h3 class="serif-font" style="font-size: 1.5rem; font-weight: bold;">{{ __('mvhf.Certificate ISO 9001') }}</h3>
                    <div class="certificate-box">
                        <img src="{{ asset('images/iso9001_2008.png') }}" alt="ISO 9001:2008" onerror="this.parentElement.innerHTML='<span style=\'color:#9ca3af\'>ISO 9001:2008 Image</span>'">
                    </div>
                </div>

                <!-- Certificate 2 -->
                <div class="card-iso">
                    <div class="icon-circle">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    </div>
                    <h3 class="serif-font" style="font-size: 1.5rem; font-weight: bold;">{{ __('mvhf.Certificate ISO 9001') }}</h3>
                    <div class="certificate-box">
                        <img src="{{ asset('images/iso9001_2015.png') }}" alt="ISO 9001:2015" onerror="this.parentElement.innerHTML='<span style=\'color:#9ca3af\'>ISO 9001:2015 Image</span>'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
@endsection
