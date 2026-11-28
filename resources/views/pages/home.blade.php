@extends('layouts.app')

@section('title', 'Ridgepasture Stables')
@section('meta_description', 'Full-care horse boarding in the Bluegrass — stall care, pasture rotation, arena time, and feed programs tracked from intake through monthly invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgepasture<br>Stables</h1>
        <p>Full-care horse boarding in the Bluegrass — stall care, pasture rotation, arena time, and feed programs tracked from intake through monthly invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour the barn</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View boarding options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgepasture offers full-care boarding, pasture board, arena memberships, blanketing programs, trailering coordination, and overnight guest stalls across Central Kentucky.</p>
        <div class="grid-3">
            @foreach([
                ['full-care-board','Full-Care Board','Stall, turnout, and feed sheets that stick.','https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80'],
                ['pasture-board','Pasture Board','Field board with logged group mates.','https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80'],
                ['arena-membership','Arena Membership','Booked arena slots without collisions.','https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why owners board at Ridgepasture</h2>
        <p class="lede">A Lexington barn that treats feed sheets, turnout maps, and farrier days as one ops system — not sticky notes on the tack room door.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Rotation-aware turnout</h3>
                <p>Pasture groups and rest paddocks logged so grass and horses stay healthy.</p>
            </div>
            <div class="panel">
                <h3>Feed sheets that stick</h3>
                <p>Grain, hay, and supplements printed for every shift.</p>
            </div>
            <div class="panel">
                <h3>ERP-run boarding</h3>
                <p>Stalls, arena bookings, and invoices live in one stack for owners.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgepasture ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Horses boarded</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Open stalls</div>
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
