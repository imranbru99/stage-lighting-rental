@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Luxrig rents LED wash packs, movers, consoles, truss kits, and tech support across Greater Los Angeles.</p>
        <div class="grid-3">
            @foreach([
                ['led-wash-pack','LED Wash Pack','https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1600&q=80'],
                ['moving-head-pack','Moving Head Pack','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80'],
                ['lighting-console','Lighting Console','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'],
                ['truss-package','Truss Package','https://images.unsplash.com/photo-1459749411177-039905411ded?auto=format&fit=crop&w=1600&q=80'],
                ['tech-support','Tech Support','https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1600&q=80'],
                ['strike-return','Strike & Return','https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=1600&q=80'],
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
