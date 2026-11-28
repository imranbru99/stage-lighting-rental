@extends('layouts.app')

@section('title', 'Luxrig Stage Lighting')
@section('meta_description', 'Rent LED washes, movers, and consoles with LA load-in windows — patch notes, truss packages, and ERP inventory that keep techs and producers aligned.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Luxrig<br>Stage Lighting</h1>
        <p>Rent LED washes, movers, and consoles with LA load-in windows — patch notes, truss packages, and ERP inventory that keep techs and producers aligned.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve lighting package</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse fixture kits</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Luxrig rents LED wash packs, movers, consoles, truss kits, and tech support across Greater Los Angeles.</p>
        <div class="grid-3">
            @foreach([
                ['led-wash-pack','LED Wash Pack','Color washes for stages and rooms.','https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1600&q=80'],
                ['moving-head-pack','Moving Head Pack','Spots and washes with DMX sheets.','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80'],
                ['lighting-console','Lighting Console','Show-file ready desks for resident techs.','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why productions choose Luxrig</h2>
        <p class="lede">Lighting houses lose call times when fixture counts and truck routes disagree. We keep inventory, patch notes, and invoices on one board.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fixture honesty</h3>
                <p>SKU availability shows before you commit a plot.</p>
            </div>
            <div class="panel">
                <h3>Tech-ready packs</h3>
                <p>Consoles ship with patch templates and cable counts.</p>
            </div>
            <div class="panel">
                <h3>ERP load-ins</h3>
                <p>Load-in, show, and strike windows stay visible for crew.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Luxrig ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>74</strong> Active shows</div>
                    <div class="metric"><strong>$198k</strong> Pipeline</div>
                    <div class="metric"><strong>3.1k</strong> Fixtures</div>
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
