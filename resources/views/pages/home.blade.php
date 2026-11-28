@extends('layouts.app')

@section('title', 'Thermshield Insulation')
@section('meta_description', 'Twin Cities insulation crews who air-seal first, then hit R-values that match Minnesota winters — attic blow-in, dense-pack walls, and rim joists with bag counts on the job card.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Thermshield<br>Insulation</h1>
        <p>Twin Cities insulation crews who air-seal first, then hit R-values that match Minnesota winters — attic blow-in, dense-pack walls, and rim joists with bag counts on the job card.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an attic assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare insulation options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Thermshield installs attic blow-in, closed-cell spray foam, wall dense-pack, rim-joist foam, air sealing, and light-commercial insulation across Minneapolis and St. Paul.</p>
        <div class="grid-3">
            @foreach([
                ['attic-blow-in','Attic Blow-In','Depth to climate-zone R-value.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['closed-cell-spray-foam','Closed-Cell Spray Foam','Rims and tight cavities.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['air-sealing-package','Air Sealing Package','Bypasses sealed before blow.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why the Twin Cities pick Thermshield</h2>
        <p class="lede">Insulation techs who publish air-seal steps, bag counts, and ventilation checks before the blower starts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Air seal before blow</h3>
                <p>Gaps first — then depth that holds.</p>
            </div>
            <div class="panel">
                <h3>Bag counts tracked</h3>
                <p>Material pulls and waste notes live in the ERP.</p>
            </div>
            <div class="panel">
                <h3>Ventilation checked</h3>
                <p>Baffles and soffits confirmed so moisture has a path.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Thermshield ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Jobs this week</div>
                    <div class="metric"><strong>$94k</strong> Install pipeline</div>
                    <div class="metric"><strong>6</strong> Attics queued</div>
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
