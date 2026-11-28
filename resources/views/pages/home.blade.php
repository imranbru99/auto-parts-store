@extends('layouts.app')

@section('title', 'Torquebay Auto Parts')
@section('meta_description', 'Phoenix auto parts with VIN-aware counter lookups, shop accounts, and shelf counts that match the bin — so you leave with the right rotor the first time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Torquebay<br>Auto Parts</h1>
        <p>Phoenix auto parts with VIN-aware counter lookups, shop accounts, and shelf counts that match the bin — so you leave with the right rotor the first time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a parts quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse counter services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Torquebay handles hard parts lookups, brake and battery sales, fluid fills, shop will-call accounts, same-day delivery routes, and core returns for Phoenix DIY and professional shops.</p>
        <div class="grid-3">
            @foreach([
                ['parts-lookup','Parts Lookup','VIN-aware applications with saved notes.','https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1600&q=80'],
                ['brake-parts','Brake Parts','Pads, rotors, and hardware together.','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['shop-will-call','Shop Will-Call','Ready times shops can plan around.','https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix counters at Torquebay</h2>
        <p class="lede">Parts people who treat applications, cores, and restocks as craft — tracked from lookup to invoice.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Application memory</h3>
                <p>Vehicle notes stay on the customer record for faster reorders.</p>
            </div>
            <div class="panel">
                <h3>Honest bin counts</h3>
                <p>Inventory syncs so the counter does not promise empty shelves.</p>
            </div>
            <div class="panel">
                <h3>Shop ERP</h3>
                <p>Will-calls, deliveries, and invoices live in Filament for the desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Torquebay ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>112</strong> Open will-calls</div>
                    <div class="metric"><strong>$186k</strong> Month parts</div>
                    <div class="metric"><strong>3.4k</strong> Active SKUs</div>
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
