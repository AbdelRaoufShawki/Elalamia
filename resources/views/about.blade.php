@extends('layouts.app')

@section('title','About')

@section('content')
    <div class="about-simple-container">

        <!-- Header Section -->
        <div class="about-intro-box">
            <span>{{ __('about.Our Story') }}</span>
            <h1>{{ __('about.Who We Are') }}</h1>
        </div>

        <!-- Main Content -->
        <div class="about-split-view">
            <!-- Image Side -->
            <div class="about-image-side">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800" alt="Team Working">
            </div>

            <!-- Text Content Side -->
            <div class="about-content-side">
                <h2>{{ __('about.Our Journey') }}</h2>
                <p>
                   {{__('about.The company aims to provide its products with a high level of quality that depends on the training and increase the awareness of the employees to satisfy the customer and achieve the goal of the company is to take the lead and excellence in the industry of automotive components and the manufacturing the household appliances by providing global levels of its products In order to achieve these objectives, so the company has established, documented and implemented the quality of management system and maintains it, and we works to the continuously improvement')}}
                </p>
            </div>
        </div>

        <!-- Brief Note Section -->
        <div class="about-footer-note">
            <h3>{{ __('about.Leading with Purpose') }}</h3>
            <p>{{ __('about.Our commitment to excellence and innovation continues to drive every project we undertake.') }}</p>
        </div>

    </div>


@endsection
