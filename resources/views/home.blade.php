@extends('layouts.main')

@section('title', 'Home - Your Trusted Healthcare Partner')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Animation -->
    <div class="absolute inset-0 medical-gradient opacity-10"></div>
    
    <!-- Floating Medical Icons -->
    <div class="absolute inset-0 pointer-events-none">
        <i class="fas fa-stethoscope absolute top-20 left-10 text-6xl text-blue-200 floating" style="animation-delay: 0s;"></i>
        <i class="fas fa-heartbeat absolute top-40 right-20 text-4xl text-purple-200 floating" style="animation-delay: 1s;"></i>
        <i class="fas fa-user-md absolute bottom-40 left-20 text-5xl text-blue-200 floating" style="animation-delay: 2s;"></i>
        <i class="fas fa-hospital absolute bottom-20 right-10 text-4xl text-purple-200 floating" style="animation-delay: 1.5s;"></i>
    </div>

    <div class="container mx-auto px-4 text-center z-10">
        <div class="slide-in-left">
            <h1 class="hero-title mb-6">HEAL&SMILE</h1>
            <p class="text-xl md:text-2xl text-gray-600 mb-8 font-light max-w-3xl mx-auto">
                Transform your hospital operations with our comprehensive, digital healthcare management solution. 
                Streamline workflows, enhance patient care, and improve efficiency.
            </p>
            
            <div class="flex flex-col md:flex-row gap-4 justify-center items-center mb-12">
                <a href="{{ route('register') }}" class="btn-medical text-lg px-8 py-4 hover-scale">
                    Get Started Today
                </a>
                <a href="#features" class="flex items-center space-x-2 text-gray-600 hover:text-blue-500 transition-colors duration-300">
                    <span class="text-lg">Learn More</span>
                    <i class="fas fa-arrow-down"></i>
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16 fade-in">
            <div class="medical-card p-6 hover-scale">
                <i class="fas fa-users medical-icon"></i>
                <h3 class="text-3xl font-bold text-gray-800 mb-2">1000+</h3>
                <p class="text-gray-600">Patients Managed</p>
            </div>
            <div class="medical-card p-6 hover-scale">
                <i class="fas fa-user-md medical-icon"></i>
                <h3 class="text-3xl font-bold text-gray-800 mb-2">50+</h3>
                <p class="text-gray-600">Doctors</p>
            </div>
            <div class="medical-card p-6 hover-scale">
                <i class="fas fa-calendar-check medical-icon"></i>
                <h3 class="text-3xl font-bold text-gray-800 mb-2">5000+</h3>
                <p class="text-gray-600">Appointments</p>
            </div>
            <div class="medical-card p-6 hover-scale">
                <i class="fas fa-clock medical-icon"></i>
                <h3 class="text-3xl font-bold text-gray-800 mb-2">24/7</h3>
                <p class="text-gray-600">Support</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Comprehensive Healthcare Solutions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our platform offers everything you need to manage your hospital efficiently and effectively
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-user-injured medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Patient Management</h3>
                <p class="text-gray-600">
                    Complete patient records management with medical history, treatments, and real-time monitoring capabilities.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-calendar-alt medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Smart Scheduling</h3>
                <p class="text-gray-600">
                    Intelligent appointment booking system with automated reminders and conflict resolution.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-pills medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Inventory Control</h3>
                <p class="text-gray-600">
                    Track medical supplies, medications, and equipment with automated reorder alerts.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-file-invoice-dollar medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Billing & Insurance</h3>
                <p class="text-gray-600">
                    Streamlined billing processes with insurance claim management and payment tracking.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-chart-line medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Analytics & Reports</h3>
                <p class="text-gray-600">
                    Comprehensive reporting tools for operational insights and performance optimization.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale fade-in">
                <i class="fas fa-shield-alt medical-icon"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Security & Compliance</h3>
                <p class="text-gray-600">
                    HIPAA-compliant security measures to protect sensitive patient information.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto text-white">
            <h2 class="text-4xl font-bold mb-6">Ready to Transform Your Hospital?</h2>
            <p class="text-xl mb-8 opacity-90">
                Join hundreds of healthcare facilities that trust HEAL&SMILE for their daily operations. 
                Start your digital transformation journey today.
            </p>
            
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition-all duration-300 hover-scale">
                    Start Free Trial
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-blue-600 transition-all duration-300">
                    Contact Sales
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">What Healthcare Professionals Say</h2>
            <p class="text-xl text-gray-600">Trusted by medical professionals worldwide</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="medical-card p-8 text-center">
                <div class="w-20 h-20 bg-gray-300 rounded-full mx-auto mb-4"></div>
                <p class="text-gray-600 mb-4 italic">
                    "HEAL&SMILE has revolutionized our patient management. The system is intuitive and has significantly reduced our administrative workload."
                </p>
                <h4 class="text-lg font-semibold text-gray-800">Dr. Sarah Johnson</h4>
                <p class="text-gray-500">Chief Medical Officer</p>
            </div>

            <div class="medical-card p-8 text-center">
                <div class="w-20 h-20 bg-gray-300 rounded-full mx-auto mb-4"></div>
                <p class="text-gray-600 mb-4 italic">
                    "The appointment scheduling feature is a game-changer. We've seen a 40% reduction in scheduling conflicts since implementation."
                </p>
                <h4 class="text-lg font-semibold text-gray-800">Michael Chen</h4>
                <p class="text-gray-500">Hospital Administrator</p>
            </div>

            <div class="medical-card p-8 text-center">
                <div class="w-20 h-20 bg-gray-300 rounded-full mx-auto mb-4"></div>
                <p class="text-gray-600 mb-4 italic">
                    "Our billing accuracy has improved dramatically. The system handles insurance claims seamlessly and reduces manual errors."
                </p>
                <h4 class="text-lg font-semibold text-gray-800">Emma Rodriguez</h4>
                <p class="text-gray-500">Finance Director</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Add intersection observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);

    // Observe all elements with animation classes
    document.querySelectorAll('.hover-scale, .medical-card').forEach(el => {
        observer.observe(el);
    });

    // Add parallax effect to floating icons
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelectorAll('.floating');
        
        parallax.forEach(element => {
            const speed = 0.2;
            element.style.transform = `translateY(${scrolled * speed}px)`;
        });
    });
</script>
@endpush
