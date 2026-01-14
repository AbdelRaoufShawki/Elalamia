@extends('layouts.app')

@section('title','Show_Filde')

@section('content')



    <section class="onal-fix-section">
        <div class="onal-fix-container container">
             <div class="onal-fix-grid">

                @foreach ($filde->content as $filde)
                <div class="onal-fix-item">
                    <div class="onal-fix-img-box">
                        <img src="{{ asset($filde->image) }}" alt="Field">
                    </div>
                    <div class="onal-fix-content">
                        <h3> {{ $filde->title[app()->getLocale()] ?? $filde->title['en'] }}</h3>
                        <p>{{ $filde->description[app()->getLocale()] ?? $filde->details['en'] }}</p>
                    </div>
                </div>
                @endforeach


            </div>
        </div>
    </section>








@endsection
