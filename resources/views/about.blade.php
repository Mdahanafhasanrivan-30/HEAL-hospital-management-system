@extends('layouts.main')

@section('title', 'About Us')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-bold mb-6">About HEAL&SMILE</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Transforming healthcare through innovative digital solutions designed to enhance patient care and streamline hospital operations.
        </p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="slide-in-left">
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-lg text-gray-600 mb-6">
                    To revolutionize healthcare management by providing comprehensive, user-friendly digital solutions that improve efficiency, accuracy, and patient satisfaction in hospitals worldwide.
                </p>
                <p class="text-lg text-gray-600">
                    We believe that technology should enhance human care, not complicate it. Our platform is designed to be intuitive, reliable, and secure, ensuring that healthcare professionals can focus on what matters most - their patients.
                </p>
            </div>
            <div class="slide-in-right">
                <div class="medical-card p-8">
                    <i class="fas fa-heart text-6xl text-blue-500 mb-6"></i>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Patient-Centered Care</h3>
                    <p class="text-gray-600">
                        Every feature we develop is designed with the patient experience in mind, ensuring better health outcomes and satisfaction.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Story</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Born from the vision to digitize healthcare operations and improve patient care globally
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="medical-card p-8 text-center hover-scale">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-2xl text-blue-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">2020 - The Idea</h3>
                <p class="text-gray-600">
                    Recognizing the need for digital transformation in healthcare, our team began developing solutions to modernize hospital operations.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-code text-2xl text-green-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">2021 - Development</h3>
                <p class="text-gray-600">
                    Extensive research and development phase, working closely with healthcare professionals to understand their needs.
                </p>
            </div>

            <div class="medical-card p-8 text-center hover-scale">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-rocket text-2xl text-purple-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">2025 - Launch</h3>
                <p class="text-gray-600">
                    Official launch of HEAL&SMILE, now serving healthcare facilities and improving patient care worldwide.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Values</h2>
            <p class="text-xl text-gray-600">The principles that guide everything we do</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl text-blue-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Security</h3>
                <p class="text-gray-600">HIPAA-compliant security measures to protect sensitive patient information.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-3xl text-green-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Collaboration</h3>
                <p class="text-gray-600">Fostering teamwork between healthcare professionals for better patient outcomes.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-3xl text-purple-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Innovation</h3>
                <p class="text-gray-600">Continuously improving our platform with cutting-edge technology.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-3xl text-orange-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Compassion</h3>
                <p class="text-gray-600">Putting patient care and well-being at the center of everything we do.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 medical-gradient">
    <div class="container mx-auto px-4 text-center text-white">
        <h2 class="text-4xl font-bold mb-6">Ready to Transform Your Healthcare Operations?</h2>
        <p class="text-xl mb-8 opacity-90">
            Join thousands of healthcare professionals who trust HEAL&SMILE for their daily operations.
        </p>
        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition-all duration-300 hover-scale">
            Get Started Today
        </a>
    </div>
</section>
@endsection
