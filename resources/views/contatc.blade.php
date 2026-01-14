@extends('layouts.app')

@section('title','Contact')

@section('content')
    <div class="contact-section-wrapper">

        <!-- Left Sidebar (Contact Info) -->
        <div class="sidebar-info">
            <div class="info-card-box">
                <h2>{{ __('contact.Contact Info') }}</h2>

                <div class="contact-detail-item">
                    <div class="detail-icon-box"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="detail-text">
                        <p>{{ __('contact.Representative') }}</p>
                        <p>{{ __('contact.Tawfeek Amer') }}</p>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <div class="detail-icon-box"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="detail-text">
                        <p>{{ __('contact.Location') }}</p>
                        <p>{{ __('contact.Tenth of Ramadan City, Industrial Zone 3, Egypt') }}</p>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <div class="detail-icon-box"><i class="fa-solid fa-phone"></i></div>
                    <div class="detail-text">
                        <p>{{ __('contact.Support Line') }}</p>
                        <p>+20 1001 645 842</p>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-container-frame">
                <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d55137.59321532388!2d31.812113180780734!3d30.262743910819296!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzDCsDE2JzM1LjIiTiAzMcKwNDcnMDkuNyJF!5e0!3m2!1sen!2seg!4v1767719721893!5m2!1sen!2seg" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <!-- Right Side (Form) -->
        <div class="form-main-container">
            <div class="header-form">
                <h2>{{ __('contact.Send a Message') }}</h2>
                <p>{{ __("contact.We'd love to hear from you. Send us your inquiry below.") }}</p>
            </div>

            <form action="{{ route('insert_contact') }}" method="POST">
                @csrf
                <div class="inputs-grid">
                    <div class="field-group">
                        <label>{{ __('contact.Full Name') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" placeholder="John Doe" name="name">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>{{ __('contact.Company') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-regular fa-building"></i>
                            <input type="text" placeholder="Company Name" name="company">
                        </div>
                    </div>

                    <div class="field-group span-2">
                        <label>{{ __('contact.Address') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-map-location"></i>
                            <input type="text" placeholder="Street, City, Country" name="address">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>{{ __('contact.Email Address') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" placeholder="john@example.com" name="email">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>{{ __('contact.Phone Number') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-mobile-screen"></i>
                            <input type="tel" placeholder="+20..." name="phone">
                        </div>
                    </div>

                    <div class="field-group span-2">
                        <label>{{ __('contact.Subject') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-tag"></i>
                            <input type="text" placeholder="What is this about?" name="subject">
                        </div>
                    </div>

                    <div class="field-group span-2">
                        <label>{{ __('contact.Message Details') }}</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-regular fa-comments" style="top: 25px;"></i>
                            <textarea rows="5" placeholder="Write your message here..." name="message"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        {{ __('contact.Send Message') }}
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>

    @endsection
