@extends('layouts.app')

@section('title', 'Help Desk - Convocation 2026')

@section('content')
@php $helpdeskPhone = '9875991733'; @endphp

<div class="induction-page">

    <!-- Header (agar layouts.app mein pehle se header hai, to ye block hata do) -->
    <header id="header" class="header-scrolled">
        <div class="container-fluid">
            <div class="header-container">
                <a href="{{ url('/') }}" class="header-logo-primary primary-logo" aria-label="Chandigarh Group of Colleges">
                    <img src="{{ asset('images/full-logo.gif') }}" alt="Chandigarh Group of Colleges" class="website-header-logo logo-dark">
                </a>
                <div class="header-right-section">
                    <a href="{{ url('/') }}" class="nav-button login-button text-decoration-none">
                        <span class="btn-text-full">Back to Home</span>
                        <span class="btn-text-short">Home</span>
                        <img src="{{ asset('images/Arrow-13.png') }}" alt="" class="nav-arrow">
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Banner -->
    <section class="hd-hero" style="background-image:url('{{ asset('images/help-desk-banner.jpg') }}')">
        <div class="hd-hero__overlay"></div>
        <div class="hd-hero__inner container-xxl">
            <h1>Help Desk</h1>
            <div class="hd-hero__line" aria-hidden="true"></div>
            <p>Our team is here to help you.</p>
        </div>
    </section>

    <!-- Phone -->
    <section class="hd-main">
        <div class="hd-card">
            <span class="hd-card__icon" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.3.2 2.5.6 3.6a1 1 0 0 1-.25 1z"/></svg>
            </span>
            <p class="hd-card__label">Phone number</p>
            <a href="tel:+917341103762" class="hd-card__number">7341103762</a>
            <a href="tel:+917341103762" class="hd-card__call">Call now</a>
        </div>
    </section>

</div>
@endsection