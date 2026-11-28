@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clipwright delivers barbering fundamentals, advanced fade labs, hot towel shave clinics, shop-floor apprenticeships, board exam prep, and business-of-barbering workshops across Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['barbering-fundamentals','Barbering Fundamentals','https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-fade-lab','Advanced Fade Lab','https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80'],
                ['hot-towel-shave-clinic','Hot Towel Shave Clinic','https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1600&q=80'],
                ['shop-floor-apprenticeship','Shop-Floor Apprenticeship','https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=1600&q=80'],
                ['board-exam-prep','Board Exam Prep','https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=1600&q=80'],
                ['business-of-barbering','Business of Barbering','https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&w=1600&q=80'],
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
