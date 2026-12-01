@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ndahridge offers Cadet Skills Diagnostic, Combined Services Coaching, Joint Doctrine Review Block, Khadakwasla Lab Studio, Tri-Service Cadet Cohort, and Academy Superintendent Progress Review across Pune, Khadakwasla, Bavdhan, Sinhagad & Western MMR.</p>
        <div class="grid-3">
            @foreach([
                ['cadet-skills-diagnostic','Cadet Skills Diagnostic','https://images.unsplash.com/photo-1543269664-56d69c78109d?auto=format&fit=crop&w=1600&q=80'],
                ['combined-services-coaching','Combined Services Coaching','https://images.unsplash.com/photo-1523242195212-3a8077ea91eb?auto=format&fit=crop&w=1600&q=80'],
                ['joint-doctrine-review-block','Joint Doctrine Review Block','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['khadakwasla-lab-studio','Khadakwasla Lab Studio','https://images.unsplash.com/photo-1434030212721-67249d1b3ead?auto=format&fit=crop&w=1600&q=80'],
                ['tri-service-cadet-cohort','Tri-Service Cadet Cohort','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['academy-superintendent-progress-review','Academy Superintendent Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
