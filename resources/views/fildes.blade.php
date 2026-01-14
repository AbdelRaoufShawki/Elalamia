@extends('layouts.app')

@section('title','Fildes')
@section('content')

<br>

    <div class="container">
        <div class="header">
            <h1>Fields of Business</h1>
        </div>

        <div class="products-grid">
        @foreach ($fildes as $fildes)

            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset($fildes->image) }}" alt="Field">
                </div>
                <div class="product-info">
                    <h2 class="product-title"> {{ $fildes->title[app()->getLocale()] ?? $fildes->title['en'] }}</h2>
                    <p class="product-description">{{ $fildes->details[app()->getLocale()] ?? $fildes->details['en'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

    </div>

    <br>
@endsection
