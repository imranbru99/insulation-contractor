@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Thermshield installs attic blow-in, closed-cell spray foam, wall dense-pack, rim-joist foam, air sealing, and light-commercial insulation across Minneapolis and St. Paul.</p>
        <div class="grid-3">
            @foreach([
                ['attic-blow-in','Attic Blow-In','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['closed-cell-spray-foam','Closed-Cell Spray Foam','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['wall-dense-pack','Wall Dense-Pack','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
                ['rim-joist-foam','Rim-Joist Foam','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['air-sealing-package','Air Sealing Package','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80'],
                ['light-commercial','Light Commercial','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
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
