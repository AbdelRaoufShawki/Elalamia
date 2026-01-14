@extends('layouts.app')


@section('title','Vision')

@section('content')

    <div class="hero-section">
        <div class="container">
            <div class="card-vm">

                <!-- Left Side: Vision Content -->
                <div class="vision-content">
                    <div class="badge">{{ __('mvhf.Our Vision') }}</div>
                    <h1>{{ __('mvhf.Towards an') }} <span>{{ __('mvhf.Innovative') }}</span> {{ __('mvhf.and Sustainable Future') }}</h1>
                    <p class="description">
                        {{ __('mvhf.We strive in our c ompany to provide smart solutions that exceed expectations, focusing on quality and innovation to be the primary partner for our clients in their journey of success and digital transformation.') }}
                    </p>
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
