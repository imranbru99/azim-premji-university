@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Premjiwell offers Education Skills Diagnostic, Quantitative Education Coaching, Policy Evidence Review Block, Pixel Park Lab Studio, Graduate Education Cohort, and Faculty Progress Review across Bengaluru, Whitefield, Mysuru Road, Electronic City & Greater Karnataka.</p>
        <div class="grid-3">
            @foreach([
                ['education-skills-diagnostic','Education Skills Diagnostic','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-education-coaching','Quantitative Education Coaching','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['policy-evidence-review-block','Policy Evidence Review Block','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['pixel-park-lab-studio','Pixel Park Lab Studio','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-education-cohort','Graduate Education Cohort','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
