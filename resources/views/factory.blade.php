@extends('layouts.app')

@section('title','Factory')


@section('content')
    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>{{ __('mvhf.Factory Equipments') }}</h1>
            <p>{{ __('mvhf.Empowering global manufacturing with high-performance engineering equipment. Precision, reliability, and innovation in every machine.') }}</p>
        </div>
    </header>

    <!-- Equipments Section -->
    <section class="equip-section">
        <div class="container">
            <div class="grid">

                <!-- Card 1 -->
                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/hydraulic.avif') }}" alt="Hydraulic Press Machine">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Hydraulic Press') }}</h3>
                        <p>{{ __('mvhf.Hydraulic presses with capacity starts From 80 tons to 800 tons (Dimensions of the cut, and chats up to 2500 mm * 1600 mm)') }}</p>
                    </div>
                </article>

                <!-- Card 2 -->
                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/mkabse.jpeg') }}" alt="CNC Laser Cutter">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Eccentric presses with capacitiy starts') }}</h3>
                        <p>{{ __('mvhf.Eccentric presses with capacitiy starts   From 25 tons to 250 tons.') }}</p>

                    </div>
                </article>

                <!-- Card 3 -->
                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/makbse_bender.jpg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Hydraulic bender') }}</h3>
                        <p>{{ __('mvhf.A hydraulic bender is a machine used to bend pipes, tubes, or metal bars into specific angles or shapes using hydraulic pressure') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/machine_cut.jpeg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Sheering machines') }}</h3>
                        <p>{{ __('mvhf.A shearing machine is used to cut sheets of metal into desired sizes and shapes by applying a straight shearing force') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/machine_co2.jpg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.CO2 welding machines') }}</h3>
                        <p>{{ __('mvhf.A CO2 welding machine is used for welding metals together using a continuous flow of CO2 gas to protect the weld from contamination, commonly known as MIG (Metal Inert Gas) welding') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/machine_elct.jpg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Electric welding machines') }}</h3>
                        <p>{{ __('mvhf.An electric welding machine is used to join metals together by creating an electric arc that melts the metal at the joint, allowing it to fuse when it cools.') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/spot.jpg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Spot welding machines') }}</h3>
                        <p>{{ __('mvhf.A spot welding machine is used to join two or more metal sheets together by applying heat and pressure at small localized points, creating weld “spots.”') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/sawing.jpeg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Automatic sawing machines') }}</h3>
                        <p>{{ __('mvhf.An automatic sawing machine is used to cut materials like metal, wood, or plastic automatically, following precise measurements and angles without manual effort') }}</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image">
                        <img src="{{ asset('images/thread.jpg') }}" alt="Industrial Welding Robot">
                    </div>
                    <div class="card-body">
                        <h3>{{ __('mvhf.Threading machines') }}</h3>
                        <p>{{ __('mvhf.A threading machine is used to cut threads on pipes, rods, or bolts so they can be screwed or fastened together') }}</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

@endsection
