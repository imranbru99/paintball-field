@extends('layouts.app')

@section('title', 'Splattridge Paintball')
@section('meta_description', 'Charlotte paintball with wooded fields, chronograph gates, and scenario weekends — rentals, paint cases, and invoices in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Splattridge<br>Paintball</h1>
        <p>Charlotte paintball with wooded fields, chronograph gates, and scenario weekends — rentals, paint cases, and invoices in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a field day</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See field packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Splattridge offers open field days, private field rentals, scenario events, marker rentals, paint cases, and air fills across metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['open-field-day','Open Field Day','Chrono gates and staged bunkers.','https://images.unsplash.com/photo-1628771065518-0d82f1935462?auto=format&fit=crop&w=1600&q=80'],
                ['private-field-rental','Private Field Rental','Exclusive blocks for teams.','https://images.unsplash.com/photo-1551698618-1dfe5d97d256?auto=format&fit=crop&w=1600&q=80'],
                ['scenario-event','Scenario Event','Objectives with paint staging.','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Charlotte plays Splattridge</h2>
        <p class="lede">A field that treats chrono limits, paint stock, and private bookings as one system — not a cash box at the gate.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fields with chrono gates</h3>
                <p>FPS limits and rental markers stay on the day sheet.</p>
            </div>
            <div class="panel">
                <h3>Scenario weekends that scale</h3>
                <p>Bunkers, refs, and paint cases share one ops board.</p>
            </div>
            <div class="panel">
                <h3>ERP-run rentals</h3>
                <p>Masks, markers, and air fills track with every booking.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Splattridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Players weekend</div>
                    <div class="metric"><strong>$31k</strong> Paint pipeline</div>
                    <div class="metric"><strong>9</strong> Private fields</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
