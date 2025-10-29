@extends('layouts.app')

@section('title', 'About Us - SneakPeak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h1 class="display-4 text-center mb-4 fw-bold">About SneakPeak</h1>
                    <div class="divider mb-5"></div>
                    
                    <div class="row align-items-center mb-5">
                        <div class="col-lg-6 mb-4 mb-lg-0">
                            <img src="https://via.placeholder.com/600x400?text=About+Us" alt="About SneakPeak" class="img-fluid rounded shadow">
                        </div>
                        <div class="col-lg-6">
                            <h2 class="h3 mb-4">Our Story</h2>
                            <p class="lead">Founded in 2023, SneakPeak was born out of a passion for sneakers and streetwear culture.</p>
                            <p>We curate the most sought-after sneakers from top brands like Nike, Adidas, Jordan, and more, bringing you the latest drops and exclusive releases.</p>
                            <p>Our mission is to provide sneaker enthusiasts with a seamless shopping experience, authentic products, and exceptional customer service.</p>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-4 mb-4">
                            <div class="text-center p-4 h-100 bg-light rounded">
                                <div class="icon-box mb-3">
                                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                                </div>
                                <h3 class="h5 mb-3">100% Authentic</h3>
                                <p class="mb-0">All our products are 100% authentic and sourced directly from authorized retailers and brands.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="text-center p-4 h-100 bg-light rounded">
                                <div class="icon-box mb-3">
                                    <i class="fas fa-truck fa-3x text-primary"></i>
                                </div>
                                <h3 class="h5 mb-3">Fast Shipping</h3>
                                <p class="mb-0">We offer fast and reliable shipping with tracking to ensure your sneakers arrive safely.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="text-center p-4 h-100 bg-light rounded">
                                <div class="icon-box mb-3">
                                    <i class="fas fa-headset fa-3x text-primary"></i>
                                </div>
                                <h3 class="h5 mb-3">24/7 Support</h3>
                                <p class="mb-0">Our dedicated support team is available around the clock to assist you with any questions.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
