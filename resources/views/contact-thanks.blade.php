@extends('layouts.app')

@section('title', 'Thank You')

@section('content')
<section class="py-5">
    <div class="container text-center">
        <h1 class="fw-bolder text-success">Thank You!</h1>
        <p class="lead">Your message has been received. We’ll get back to you soon.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">Back to Home</a>
    </div>
</section>
@endsection
