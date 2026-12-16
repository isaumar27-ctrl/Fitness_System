@extends('layouts.fitness')

@section('content')



<section class="hero">

<h1>BUILD YOUR STRONGER SELF</h1>

<p>Transform your body, strengthen your mind,and achieve your fitness goals with us.</p>

<a href="{{ route('workouts.index') }}" class="hero-button">Explore Workouts</a>

<a href="{{ route('bookings.index') }}" class="hero-button">Book a Session</a>

</section>

<section id="about" class="content-section">

<h2>About Our Fitness Centre</h2>

<p>Welcome to our Fitness System, where your fitness journey
 matters. We provide workout programmes designed to help
you build strength, improve endurance and live a healthier life.</p>

<p> Whether you are a beginner or an experienced athlete,
we have something to help you reach your goals.</p>

</section>

<section id="workouts" class="content-section">

    <h2>Our Featured Workouts</h2>

    <p>
        Explore our workout programmes and find the right
        training for your fitness goals.
    </p>

<div class="workout-list">

 @foreach($workouts as $workout)
 
<div class="workout-card"> {{-- Main container for one complete workout --}}

<div class="workout-media"> {{-- Container for image and video only --}}

@if($workout->image)

<div class="workout-image-card">

<img src="{{ asset('storage/' . $workout->image) }}"alt="{{ $workout->title }}">
</div>
@endif

@if($workout->video)  {{-- Display workout video if available --}}

 <div class="workout-video-card">

<video controls>  {{-- Display the video with playback controls --}}

<source src="{{ asset('storage/' . $workout->video) }}">
Your browser does not support video playback.</video>
</div>
@endif
</div>

<h3>{{ $workout->title }}</h3>

<p class="workout-description">{{ $workout->description }}</p>

<p class="workout-price">Price: {{ $workout->price }}</p>

<a href="{{ route('workouts.show', $workout->id) }}" class="btn-primary">View Workout</a>
</div>

@endforeach

</div>

<a href="{{ route('workouts.index') }}" class="btn-secondary">View All Workouts</a>

</section>

<section id="bookings" class="content-section">

<h2>Ready to Start Training?</h2>

<p>Take the first step towards a healthier and stronger you.Book your workout session today.</p>

<a href="{{ route('bookings.create') }}"class="btn-primary">Book Your Session</a>

</section>

<section id="contact" class="content-section">

<h2>Contact Us</h2>

<p>Have questions about our workouts or booking services? ,We would love to hear from you.</p>

<p>Email: info@fitnesssystem.com</p>

<p>Phone: +256 700 000 000</p>

<p>Location: Kampala, Uganda</p>

</section>


@endsection


