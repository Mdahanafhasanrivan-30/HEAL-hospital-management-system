@extends('layouts.main')

@section('title', 'Contact Us')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-bold mb-6">Contact Us</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Get in touch with our team. We're here to help you transform your healthcare operations.
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="medical-card p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Send us a Message</h2>
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                First Name *
                            </label>
                            <input 
                                id="first_name" 
                                name="first_name" 
                                value="{{ old('first_name') }}"
                                type="text" 
                                required 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                placeholder="Enter your first name"
                            >
                        </div>
                        
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Last Name *
                            </label>
                            <input 
                                id="last_name" 
                                name="last_name" 
                                value="{{ old('last_name') }}"
                                type="text" 
                                required 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                placeholder="Enter your last name"
                            >
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address *
                            </label>
                            <input 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                type="email" 
                                required 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                placeholder="Enter your email"
                            >
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input 
                                id="phone" 
                                name="phone" 
                                value="{{ old('phone') }}"
                                type="tel" 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                placeholder="Enter your phone number"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="organization" class="block text-sm font-medium text-gray-700 mb-2">
                            Organization/Hospital Name
                        </label>
                        <input 
                            id="organization" 
                            name="organization" 
                                value="{{ old('organization') }}"
                            type="text" 
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                            placeholder="Enter your organization name"
                        >
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject *
                        </label>
                        <select 
                            id="subject" 
                            name="subject" 
                            required 
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                        >
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="demo">Request Demo</option>
                            <option value="pricing">Pricing Information</option>
                            <option value="support">Technical Support</option>
                            <option value="partnership">Partnership</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Message *
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="6" 
                            required 
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                            placeholder="Tell us how we can help you..."
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <input 
                            id="newsletter" 
                            name="newsletter" 
                            type="checkbox" 
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                        >
                        <label for="newsletter" class="ml-2 block text-sm text-gray-700">
                            Subscribe to our newsletter for updates and healthcare insights
                        </label>
                    </div>

                    <div>
                        <button 
                            type="submit" 
                            class="w-full btn-medical text-lg py-4"
                        >
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="space-y-8">
                <div class="medical-card p-8">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-6">Get in Touch</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-2xl text-blue-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900">Address</h4>
                                <p class="text-gray-600">
                                    123 Medical Center Drive<br>
                                    Healthcare District<br>
                                    New York, NY 10001
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone text-2xl text-green-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900">Phone</h4>
                                <p class="text-gray-600">
                                    Sales: +1 (555) 123-4567<br>
                                    Support: +1 (555) 123-4568
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope text-2xl text-purple-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900">Email</h4>
                                <p class="text-gray-600">
                                    Sales: sales@healandsmile.com<br>
                                    Support: support@healandsmile.com
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-2xl text-orange-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900">Business Hours</h4>
                                <p class="text-gray-600">
                                    Monday - Friday: 9:00 AM - 6:00 PM EST<br>
                                    Emergency Support: 24/7
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="medical-card p-8">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-6">Quick Links</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <a href="#" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-300">
                            <i class="fas fa-play-circle text-blue-500 mr-3"></i>
                            <span class="text-sm font-medium text-blue-700">Watch Demo</span>
                        </a>
                        
                        <a href="#" class="flex items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-300">
                            <i class="fas fa-download text-green-500 mr-3"></i>
                            <span class="text-sm font-medium text-green-700">Download Brochure</span>
                        </a>
                        
                        <a href="#" class="flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-300">
                            <i class="fas fa-calendar text-purple-500 mr-3"></i>
                            <span class="text-sm font-medium text-purple-700">Schedule Demo</span>
                        </a>
                        
                        <a href="#" class="flex items-center p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors duration-300">
                            <i class="fas fa-life-ring text-orange-500 mr-3"></i>
                            <span class="text-sm font-medium text-orange-700">Support Center</span>
                        </a>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="medical-card p-8">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-6">Follow Us</h3>
                    
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition-colors duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-800 transition-colors duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors duration-300">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-xl text-gray-600">Quick answers to common questions about HEAL&SMILE</p>
        </div>

        <div class="max-w-4xl mx-auto space-y-6">
            <div class="medical-card p-6">
                <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(1)">
                    <h3 class="text-lg font-semibold text-gray-900">How secure is patient data in HEAL&SMILE?</h3>
                    <i id="faq-icon-1" class="fas fa-chevron-down text-gray-500 transition-transform duration-300"></i>
                </button>
                <div id="faq-content-1" class="hidden mt-4 text-gray-600">
                    <p>HEAL&SMILE is fully HIPAA-compliant with enterprise-grade security measures including end-to-end encryption, secure access controls, and regular security audits to protect all patient information.</p>
                </div>
            </div>

            <div class="medical-card p-6">
                <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(2)">
                    <h3 class="text-lg font-semibold text-gray-900">Can HEAL&SMILE integrate with our existing systems?</h3>
                    <i id="faq-icon-2" class="fas fa-chevron-down text-gray-500 transition-transform duration-300"></i>
                </button>
                <div id="faq-content-2" class="hidden mt-4 text-gray-600">
                    <p>Yes, HEAL&SMILE offers robust integration capabilities with most existing hospital systems, EHRs, and medical equipment through our API and custom integration services.</p>
                </div>
            </div>

            <div class="medical-card p-6">
                <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(3)">
                    <h3 class="text-lg font-semibold text-gray-900">What training is provided for staff?</h3>
                    <i id="faq-icon-3" class="fas fa-chevron-down text-gray-500 transition-transform duration-300"></i>
                </button>
                <div id="faq-content-3" class="hidden mt-4 text-gray-600">
                    <p>We provide comprehensive training programs including online tutorials, live training sessions, and on-site training for larger implementations. Our support team is also available 24/7 for ongoing assistance.</p>
                </div>
            </div>

            <div class="medical-card p-6">
                <button class="flex items-center justify-between w-full text-left" onclick="toggleFAQ(4)">
                    <h3 class="text-lg font-semibold text-gray-900">How long does implementation take?</h3>
                    <i id="faq-icon-4" class="fas fa-chevron-down text-gray-500 transition-transform duration-300"></i>
                </button>
                <div id="faq-content-4" class="hidden mt-4 text-gray-600">
                    <p>Implementation time varies by facility size and complexity. Small practices can be up and running in 1-2 weeks, while larger hospitals typically take 4-8 weeks for full implementation including data migration and staff training.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function toggleFAQ(faqNumber) {
        const content = document.getElementById(`faq-content-${faqNumber}`);
        const icon = document.getElementById(`faq-icon-${faqNumber}`);
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            content.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }

    // Form validation (targets the contact form only, so the navbar logout form keeps working)
    document.getElementById('contact-form').addEventListener('submit', function(e) {
        
        // Simple form validation
        const requiredFields = ['first_name', 'last_name', 'email', 'subject', 'message'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (!input.value.trim()) {
                input.style.borderColor = '#ef4444';
                isValid = false;
            } else {
                input.style.borderColor = '#10b981';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
</script>
@endpush
