@extends('layouts.app')

@section('title','Mission')

@section('content')



    <div class="hero-section">
        <div class="container">
            <div class="card-vm">

                <!-- Left Side: Vision Content -->
                <div class="vision-content">
                    <div class="badge">{{ __('mvhf.Our Mission') }}</div>
                    <h1>{{ __('mvhf.Towards an') }} <span>{{ __('mvhf.Innovative') }}</span> {{ __('mvhf.and Sustainable Future') }}</h1>
                    <p class="description">
{{__("mvhf.Our mission is to provide reliable solutions that meet people's everyday needs with high quality and at an affordable price. We pay attention to the smallest details and ensure that every experience with us is easy and comfortable, because customer trust and satisfaction are the foundation upon which we build our success.")}}                    </p>
                </div>

                <!-- Right Side: Logo -->
                <div class="logo-container">
                    <div class="logo-box">
                        <!-- Replace src with your actual logo URL -->
                        <img src="{{ asset('images/logo (1).png') }}"
                             alt="Company Logo"
                             onerror="this.src='https://ui-avatars.com/api/?name=Company+Logo&size=300&background=0D8ABC&color=fff'">
                    </div>
                </div>

            </div>
        </div>
    </div>

    
 @endsection
