@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Iimcrest offers Executive Skills Diagnostic, Analytics Methods Coaching, Case Review Block, Strategy Lab Studio, Fellowship Research Cohort, and Dean Progress Review across Chicago, Evanston, Oak Park, Naperville & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['executive-skills-diagnostic','Executive Skills Diagnostic','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-methods-coaching','Analytics Methods Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['case-review-block','Case Review Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['strategy-lab-studio','Strategy Lab Studio','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['fellowship-research-cohort','Fellowship Research Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
