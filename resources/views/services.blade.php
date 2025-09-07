@extends('layouts.main')

@section('title', 'Our Services')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-bold mb-6">Our Services</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Comprehensive healthcare management solutions designed to meet all your hospital's operational needs.
        </p>
    </div>
</section>

<!-- Main Services -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 mb-16">
            <div class="space-y-8">
                <div class="medical-card p-8 hover-scale">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-injured text-4xl text-blue-500"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-900 mb-3">Patient Management</h3>
                            <p class="text-gray-600 mb-4">
                                Comprehensive patient record management with medical history tracking, treatment plans, and real-time health monitoring.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Digital medical records</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Treatment history tracking</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Patient portal access</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Emergency contact management</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="medical-card p-8 hover-scale">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-calendar-alt text-4xl text-green-500"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-900 mb-3">Smart Scheduling</h3>
                            <p class="text-gray-600 mb-4">
                                Intelligent appointment booking system with automated reminders, conflict resolution, and optimal resource allocation.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Online appointment booking</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Automated reminders</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Resource optimization</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Calendar integration</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="medical-card p-8 hover-scale">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-pills text-4xl text-purple-500"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-900 mb-3">Inventory Management</h3>
                            <p class="text-gray-600 mb-4">
                                Advanced inventory tracking for medical supplies, medications, and equipment with automated reorder alerts.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Real-time inventory tracking</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Automated reorder alerts</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Supplier management</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Expiration date monitoring</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="medical-card p-8 hover-scale">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-file-invoice-dollar text-4xl text-orange-500"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-900 mb-3">Billing & Insurance</h3>
                            <p class="text-gray-600 mb-4">
                                Streamlined billing processes with insurance claim management, payment tracking, and financial reporting.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Automated billing generation</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Insurance claim processing</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Payment tracking</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Financial reporting</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Services -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Additional Features</h2>
            <p class="text-xl text-gray-600">Comprehensive tools to support all aspects of your healthcare operations</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-chart-line text-4xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Analytics & Reporting</h3>
                <p class="text-gray-600">
                    Comprehensive reporting tools for operational insights, performance metrics, and data-driven decision making.
                </p>
            </div>

            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-shield-alt text-4xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Security & Compliance</h3>
                <p class="text-gray-600">
                    HIPAA-compliant security measures with role-based access control and audit trails for complete data protection.
                </p>
            </div>

            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-mobile-alt text-4xl text-purple-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Mobile Access</h3>
                <p class="text-gray-600">
                    Access your hospital management system from anywhere with our responsive design and mobile-optimized interface.
                </p>
            </div>

            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-headset text-4xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">24/7 Support</h3>
                <p class="text-gray-600">
                    Round-the-clock technical support to ensure your hospital operations run smoothly without interruption.
                </p>
            </div>

            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-sync-alt text-4xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Data Integration</h3>
                <p class="text-gray-600">
                    Seamless integration with existing hospital systems and third-party medical equipment for unified operations.
                </p>
            </div>

            <div class="medical-card p-6 text-center hover-scale">
                <i class="fas fa-graduation-cap text-4xl text-pink-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Training & Onboarding</h3>
                <p class="text-gray-600">
                    Comprehensive training programs and onboarding support to ensure your team can maximize the platform's potential.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Service Plans -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Service Plans</h2>
            <p class="text-xl text-gray-600">Choose the plan that best fits your healthcare facility's needs</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="medical-card p-8 text-center">
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Basic</h3>
                <div class="text-4xl font-bold text-blue-500 mb-6">$99<span class="text-lg text-gray-500">/month</span></div>
                <ul class="text-left space-y-3 mb-8">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Patient Management</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Appointment Scheduling</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Basic Reporting</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Email Support</li>
                </ul>
                <button class="w-full btn-medical">Choose Basic</button>
            </div>

            <div class="medical-card p-8 text-center border-2 border-blue-500 relative">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-blue-500 text-white px-4 py-1 rounded-full text-sm">
                    Popular
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Professional</h3>
                <div class="text-4xl font-bold text-blue-500 mb-6">$199<span class="text-lg text-gray-500">/month</span></div>
                <ul class="text-left space-y-3 mb-8">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Everything in Basic</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Inventory Management</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Billing & Insurance</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Advanced Analytics</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Phone Support</li>
                </ul>
                <button class="w-full btn-medical">Choose Professional</button>
            </div>

            <div class="medical-card p-8 text-center">
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Enterprise</h3>
                <div class="text-4xl font-bold text-blue-500 mb-6">$399<span class="text-lg text-gray-500">/month</span></div>
                <ul class="text-left space-y-3 mb-8">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Everything in Professional</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Custom Integrations</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>24/7 Priority Support</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Dedicated Account Manager</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Custom Training</li>
                </ul>
                <button class="w-full btn-medical">Contact Sales</button>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center text-white">
        <h2 class="text-4xl font-bold mb-6">Ready to Get Started?</h2>
        <p class="text-xl mb-8 opacity-90">
            Transform your healthcare operations today with HEAL&SMILE's comprehensive management solutions.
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
</section>
@endsection
