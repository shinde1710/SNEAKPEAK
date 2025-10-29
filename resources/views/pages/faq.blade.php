@extends('layouts.app')

@section('title', 'Frequently Asked Questions - SneakPeak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h1 class="display-4 text-center mb-4 fw-bold">Frequently Asked Questions</h1>
                    <p class="lead text-center mb-5">Find answers to common questions about our products, shipping, returns, and more.</p>
                    
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="accordion" id="faqAccordion">
                                <!-- Ordering -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            How do I place an order?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>Placing an order is simple! Just browse our collection, select your desired items, choose your size, and click "Add to Cart." When you're ready to complete your purchase, proceed to checkout, enter your shipping and payment details, and confirm your order. You'll receive an order confirmation email with all the details.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Shipping -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            What are your shipping options?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>We offer several shipping options to meet your needs:</p>
                                            <ul>
                                                <li><strong>Standard Shipping:</strong> 3-5 business days - $5.99</li>
                                                <li><strong>Express Shipping:</strong> 1-2 business days - $12.99</li>
                                                <li><strong>Overnight Shipping:</strong> Next business day - $24.99 (Order by 2 PM EST)</li>
                                            </ul>
                                            <p class="mb-0">Free standard shipping on all orders over $100.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Returns -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            What is your return policy?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>We accept returns within 30 days of purchase for a full refund or exchange. Items must be unworn, in their original condition, and in the original packaging with all tags attached. To initiate a return:</p>
                                            <ol>
                                                <li>Log in to your account and go to Order History</li>
                                                <li>Select the item(s) you wish to return</li>
                                                <li>Print the return label and attach it to your package</li>
                                                <li>Drop off at your nearest shipping location</li>
                                            </ol>
                                            <p class="mb-0">Please note that final sale items and customized products are not eligible for returns or exchanges.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Sizing -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                            How do I know my size?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>We provide detailed size charts for all our products to help you find the perfect fit. You can find the size chart on each product page. If you're unsure about your size, we recommend:</p>
                                            <ul>
                                                <li>Measuring your feet in the evening when they're at their largest</li>
                                                <li>Wearing the type of socks you plan to wear with the shoes</li>
                                                <li>Leaving about a thumb's width of space between your longest toe and the end of the shoe</li>
                                            </ul>
                                            <p class="mb-0">If you're between sizes, we recommend sizing up for a more comfortable fit.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Authenticity -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                            Are your products authentic?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>Yes, absolutely! At SneakPeak, we are committed to selling only 100% authentic sneakers and apparel. We source all our products directly from authorized retailers and brands, and each item is carefully inspected by our authentication team before being shipped to our customers.</p>
                                            <p class="mb-0">We stand behind the authenticity of every product we sell and offer a 100% authenticity guarantee. If you have any concerns about a product's authenticity, please contact our customer service team immediately.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Payment -->
                                <div class="accordion-item mb-3 border-0 shadow-sm">
                                    <h2 class="accordion-header" id="headingSix">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                            What payment methods do you accept?
                                        </button>
                                    </h2>
                                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>We accept the following payment methods:</p>
                                            <ul>
                                                <li>Visa, Mastercard, American Express, Discover</li>
                                                <li>PayPal</li>
                                                <li>Apple Pay</li>
                                                <li>Google Pay</li>
                                                <li>Shop Pay</li>
                                                <li>Cryptocurrency (Bitcoin, Ethereum)</li>
                                            </ul>
                                            <p class="mb-0">All transactions are secure and encrypted. We do not store your payment information on our servers.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-5">
                                <h3 class="h4 mb-4">Still have questions?</h3>
                                <p>Can't find the answer you're looking for? Our customer service team is here to help!</p>
                                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
