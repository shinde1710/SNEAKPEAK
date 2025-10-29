@extends('layouts.app')

@section('title', 'Contact Us - SneakPeak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h1 class="display-4 text-center mb-4 fw-bold">Contact Us</h1>
                    <p class="lead text-center mb-5">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
                    
                    <div class="row">
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            <div class="contact-form">
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                
                                <form action="{{ route('contact.submit') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                        @error('subject')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="message" class="form-label">Your Message</label>
                                        <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-lg-5 offset-lg-1">
                            <div class="contact-info">
                                <h3 class="h4 mb-4">Get in Touch</h3>
                                
                                <div class="d-flex mb-4">
                                    <div class="me-4 text-primary">
                                        <i class="fas fa-map-marker-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h4 class="h6 mb-1">Our Location</h4>
                                        <p class="mb-0">123 Sneaker Street<br>New York, NY 10001<br>United States</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-4">
                                    <div class="me-4 text-primary">
                                        <i class="fas fa-phone-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h4 class="h6 mb-1">Phone</h4>
                                        <p class="mb-0">+1 (555) 123-4567<br>Mon - Fri, 9:00 AM - 6:00 PM EST</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-4">
                                    <div class="me-4 text-primary">
                                        <i class="fas fa-envelope fa-2x"></i>
                                    </div>
                                    <div>
                                        <h4 class="h6 mb-1">Email</h4>
                                        <p class="mb-0">support@sneakpeak.com<br>We'll respond within 24 hours</p>
                                    </div>
                                </div>
                                
                                <div class="social-links mt-5">
                                    <h4 class="h6 mb-3">Follow Us</h4>
                                    <a href="#" class="text-dark me-3"><i class="fab fa-facebook-f fa-2x"></i></a>
                                    <a href="#" class="text-dark me-3"><i class="fab fa-twitter fa-2x"></i></a>
                                    <a href="#" class="text-dark me-3"><i class="fab fa-instagram fa-2x"></i></a>
                                    <a href="#" class="text-dark"><i class="fab fa-youtube fa-2x"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
