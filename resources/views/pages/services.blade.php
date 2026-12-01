@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Canopywell offers Forestry Admissions, Forestry Degree Programs, Timber Field Practicum, Conservation Clinic Desk, Campus Housing & Registrar, and continuing forestry education pathways across Eugene, Springfield, Corvallis, Salem & Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['forestry-admissions','Forestry Admissions','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['forestry-degree-programs','Forestry Degree Programs','https://images.unsplash.com/photo-1511497587198-23adc21465f3?auto=format&fit=crop&w=1600&q=80'],
                ['timber-field-practicum','Timber Field Practicum','https://images.unsplash.com/photo-1513836279014-a89f7a068be7?auto=format&fit=crop&w=1600&q=80'],
                ['conservation-clinic-desk','Conservation Clinic Desk','https://images.unsplash.com/photo-1448375240626-882709edb190?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1473444414559-35f9eeed90ef?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-forestry-education','Continuing Forestry Education','https://images.unsplash.com/photo-1511497587198-23adc21465f3?auto=format&fit=crop&w=1600&q=80'],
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
