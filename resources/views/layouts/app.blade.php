<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
<link rel="icon" type="image/png" href="{{ asset('images/logotitle.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Abel&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

    <!-- Top Header -->
    <div class="top_header_area">
        <div class="container">
            <div class="logo-mini">
                <a href="{{ route('home') }}"><img src="{{ asset('images/Picture1.png') }}" alt="Mini Logo" onerror="this.src='https://via.placeholder.com/100x40?text=Mini+Logo'"></a>
            </div>
            <ul class="social_nav">
                <li><a href="https://www.facebook.com/elalamiafordevelopedindustrials"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="https://www.instagram.com/elalamia1111/"><i class="fa fa-instagram"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                <li><a href="https://www.youtube.com/channel/UCp056ZmIfk-jtwVIB5qDiFg?view_as=subscriber"><i class="fa fa-youtube"></i></a></li>
            </ul>
        </div>
    </div>

    <!-- Header Navbar -->
    <nav class="header_aera">
        <div class="container">
            <div class="logo">
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo (1).png') }}" alt="El-Alamia" onerror="this.src='https://via.placeholder.com/180x60?text=EL-ALAMIA'"></a>
            </div>
            <ul class="nav_links">
                <li><a href="{{ route('home') }}">{{__('nav.home')}}</a></li>
                <li><a href="{{ route('about') }}">{{ __('nav.about us') }}</a></li>
                <li><a href="{{ route('fildes') }}">{{ __('nav.fildes') }}</a></li>
                <li><a href="{{ route('new') }}">{{ __('nav.onal review') }}</a></li>
                <li><a href="{{ route('contact') }}">{{ __('nav.contact') }}</a></li>
                <li class="lang-dropdown">
                     <button class="btn-lang">
                     {{ strtoupper(app()->getLocale()) }} <i class="fa fa-caret-down"></i>
                     </button>
                         <ul class="lang-menu">
                           <li><a href="{{ route('lang.switch', 'en') }}">English</a></li>
                           <li><a href="{{ route('lang.switch', 'ar') }}">عربي</a></li>
                           <li><a href="{{ route('lang.switch', 'fr') }}">Français</a></li>
                         </ul>
                </li>

            </ul>
        </div>
    </nav>

@yield('content')




    <!-- Footer -->
    <footer class="footer_area">
        <div class="container">
            <div class="footer_row">
                <div class="footer_about">
                    <h2>{{ __('footer.EL-ALAMIA INDUSTRIES') }}</h2>
                    <p>{{ __('footer.Leading the way in advanced engineering and feeding industries since 2004. Quality and innovation are our core values.') }}</p>
                    <ul class="socail_icon">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="https://www.youtube.com/channel/UCp056ZmIfk-jtwVIB5qDiFg?view_as=subscriber"><i class="fa fa-youtube"></i></a></li>
                        <li><a href="https://www.instagram.com/elalamia1111/"><i class="fa fa-instagram"></i></a></li>
                    </ul>
                </div>
                <div class="footer_about">
                    <h2>{{ __('footer.Quick Navigation') }}</h2>
                    <ul class="quick_link">
                        <li><a href="{{ route('home') }}"><i class="fa fa-chevron-right"></i> {{ __('footer.Home Page') }}</a></li>
                        <li><a href="{{ route('about') }}"><i class="fa fa-chevron-right"></i>{{__('footer.Company Profile')}}</a></li>
                        <li><a href="{{ route('fildes') }}"><i class="fa fa-chevron-right"></i> {{ __('footer.Business Fields') }}</a></li>
                        <li><a href="{{ route('new') }}"><i class="fa fa-chevron-right"></i>{{ __('footer.Onal  Review') }}</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fa fa-chevron-right"></i> {{ __('footer.Contact Support') }}</a></li>
                    </ul>
                </div>
                <div class="footer_about">
                    <h2>{{ __('footer.Contact Information') }}</h2>
                    <ul class="my_address">
                        <li><i class="fa fa-envelope" style="color: var(--primary-color); margin-right: 10px;"></i>Tawfeek@elalamia.net</li>
                        <li><i class="fa fa-envelope" style="color: var(--primary-color); margin-right: 10px;"></i>Tawfeek_elalamia@hotmail.com</li>
                        <li><i class="fa fa-phone" style="color: var(--primary-color); margin-right: 10px;"></i> +20 1001 645 842</li>
                        <li><i class="fa fa-map-marker" style="color: var(--primary-color); margin-right: 10px;"></i>Tenth of Ramadan City, Industrial Zone 3, Egypt</li>
                        <li><i class="fa fa-map-marker" style="color: var(--primary-color); margin-right: 10px;"></i>Al-Suwaidi Compound, in front of the 5,000 area, Egypt</li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <div class="copyright_area">
        <div class="container">
            © 2026 El-Alamia Advanced Engineering Industries | Developed by <a href="#" style="color: var(--primary-color); text-decoration: none;">SR20.net</a>
        </div>
    </div>

</body>
</html>
