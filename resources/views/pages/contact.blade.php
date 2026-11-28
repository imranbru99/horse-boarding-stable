@extends('layouts.app')
@section('title', 'Contact Ridgepasture')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (859) 555-0162, WhatsApp, or send a note — Lexington, KY crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (859) 555-0162</p>
                <p><strong>Email:</strong> hello@ridgepasturestables.example</p>
                <p><strong>Address:</strong> 4100 Versailles Road, Lexington, KY 40510</p>
                <p><strong>Hours:</strong> Barn open 7am–7pm · office Mon–Sat 8am–5pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
