@extends('layouts.app')

@section('title','Onal Review')

@section('content')

<div class="app-wrapper">
    <div class="decoration-circle circle-1"></div>
    <div class="decoration-circle circle-2"></div>
<h1>{{ __('about.Onal Review') }}</h1>
<br>
    <main class="video-grid">
        <!-- فيديو 1 -->
        <div class="video-item">
            <div class="video-wrapper">
                <iframe src="{{ asset('video/review4.mp4') }}" allowfullscreen></iframe>
            </div>
        </div>

        <!-- فيديو 2 -->
        <div class="video-item">
            <div class="video-wrapper">
                <iframe src="{{ asset('video/review5.mp4') }}" allowfullscreen></iframe>
            </div>
        </div>

        <!-- فيديو 3 -->
        <div class="video-item">
            <div class="video-wrapper">
                <iframe src="{{ asset('video/review6.mp4') }}" allowfullscreen></iframe>
            </div>
        </div>

        <!-- فيديو 4 -->
        <div class="video-item">
            <div class="video-wrapper">
                <iframe src="{{ asset('video/review1.mp4') }}" allowfullscreen></iframe>
            </div>
        </div>

        <!-- فيديو 5 -->
        <div class="video-item">
            <div class="video-wrapper">
                <iframe src="{{ asset('video/review2.mp4') }}"  allowfullscreen></iframe>
            </div>
        </div>

        <!-- فيديو 6 -->
        <div class="video-item">
            <div class="video-wrapper">
                {{-- <video src=""></video> --}}
                <iframe src="{{ asset('video/reviw3.mp4') }}"  allowfullscreen></iframe>
            </div>
        </div>
    </main>
</div>

@endsection
