@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgepasture offers full-care boarding, pasture board, arena memberships, blanketing programs, trailering coordination, and overnight guest stalls across Central Kentucky.</p>
        <div class="grid-3">
            @foreach([
                ['full-care-board','Full-Care Board','https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80'],
                ['pasture-board','Pasture Board','https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80'],
                ['arena-membership','Arena Membership','https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80'],
                ['blanketing-program','Blanketing Program','https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80'],
                ['trailering-coord','Trailering Coordination','https://images.unsplash.com/photo-1450052599501-2c1d8d0d4b8e?auto=format&fit=crop&w=1600&q=80'],
                ['guest-stall','Guest Stall Night','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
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
