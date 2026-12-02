@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Digimarkcrest offers Digital Campaign Skills Diagnostic, Analytics & Metrics Coaching, Brand Storytelling Block, Yale Ave Digital Lab, Marketing Strategist Cohort, and Growth Director Progress Review across Seattle, Capitol Hill, Belltown, Fremont & Greater Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['digital-campaign-skills-diagnostic','Digital Campaign Skills Diagnostic','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-metrics-coaching','Analytics & Metrics Coaching','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['brand-storytelling-block','Brand Storytelling Block','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['yale-ave-digital-lab','Yale Ave Digital Lab','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['marketing-strategist-cohort','Marketing Strategist Cohort','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['growth-director-progress-review','Growth Director Progress Review','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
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
