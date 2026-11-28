@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Splattridge offers open field days, private field rentals, scenario events, marker rentals, paint cases, and air fills across metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['open-field-day','Open Field Day','https://images.unsplash.com/photo-1628771065518-0d82f1935462?auto=format&fit=crop&w=1600&q=80'],
                ['private-field-rental','Private Field Rental','https://images.unsplash.com/photo-1551698618-1dfe5d97d256?auto=format&fit=crop&w=1600&q=80'],
                ['scenario-event','Scenario Event','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['marker-rental-kit','Marker Rental Kit','https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80'],
                ['paint-case-order','Paint Case Order','https://images.unsplash.com/photo-1517649763962-0c623066027b?auto=format&fit=crop&w=1600&q=80'],
                ['air-fill-station','Air Fill Station','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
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
