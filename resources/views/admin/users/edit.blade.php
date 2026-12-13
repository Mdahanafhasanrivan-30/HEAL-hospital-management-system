@extends('layouts.main')

@section('title', 'Edit User')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center">
                <a href="{{ route('admin.users') }}" class="mr-4 text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-edit text-blue-500 mr-3"></i>
                        Edit User
                    </h1>
                    <p class="text-gray-600 mt-2">Update {{ $user->name }}'s account details</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="medical-card p-8">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-user text-blue-500 mr-2"></i>
                            Personal Information
                        </h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name *
                                </label>
                                <input 
                                    id="name" 
                                    name="name" 
                                    type="text" 
                                    required 
                                    value="{{ old('name', $user->name) }}"
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                    placeholder="Enter full name"
                                >
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address *
                                </label>
                                <input 
                                    id="email" 
                                    name="email" 
                                    type="email" 
                                    required 
                                    value="{{ old('email', $user->email) }}"
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                    placeholder="Enter email address"
                                >
                            </div>

                            <div>
                                <label for="age" class="block text-sm font-medium text-gray-700 mb-2">
                                    Age *
                                </label>
                                <input 
                                    id="age" 
                                    name="age" 
                                    type="number" 
                                    min="1" 
                                    max="120" 
                                    required 
                                    value="{{ old('age', $user->age) }}"
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                    placeholder="Enter age"
                                >
                            </div>

                            <div>
                                <label for="contact_no" class="block text-sm font-medium text-gray-700 mb-2">
                                    Contact Number *
                                </label>
                                <input 
                                    id="contact_no" 
                                    name="contact_no" 
                                    type="tel" 
                                    required 
                                    value="{{ old('contact_no', $user->contact_no) }}"
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                    placeholder="Enter contact number"
                                >
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">
                                    Gender *
                                </label>
                                <select 
                                    id="gender" 
                                    name="gender" 
                                    required 
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                >
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div>
                                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    Birth Date *
                                </label>
                                <input 
                                    id="birth_date" 
                                    name="birth_date" 
                                    type="date" 
                                    required 
                                    value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}"
                                    max="{{ date('Y-m-d') }}"
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-cog text-green-500 mr-2"></i>
                            Account Information
                        </h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="user_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    User Type *
                                </label>
                                <select 
                                    id="user_type" 
                                    name="user_type" 
                                    required 
                                    class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                >
                                    <option value="">Select User Type</option>
                                    <option value="patient" {{ old('user_type', $user->user_type) == 'patient' ? 'selected' : '' }}>Patient</option>
                                    <option value="doctor" {{ old('user_type', $user->user_type) == 'doctor' ? 'selected' : '' }}>Doctor</option>
                                    <option value="nurse" {{ old('user_type', $user->user_type) == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                    <option value="staff" {{ old('user_type', $user->user_type) == 'staff' ? 'selected' : '' }}>Staff Member</option>
                                    <option value="admin" {{ old('user_type', $user->user_type) == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>

                            <div id="user-type-info" class="hidden">
                                <div class="p-4 bg-blue-50 rounded-lg">
                                    <h4 class="text-sm font-medium text-blue-800 mb-2">User Type Information</h4>
                                    <p id="user-type-description" class="text-xs text-blue-700"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-lock text-purple-500 mr-2"></i>
                            Change Password
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">Leave both fields empty to keep the current password.</p>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    New Password
                                </label>
                                <div class="relative">
                                    <input 
                                        id="password" 
                                        name="password" 
                                        type="password" 
                                        class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                        placeholder="Enter a new password"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="togglePassword('password')" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                    >
                                        <i id="password-toggle-icon" class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    <p>Password must contain:</p>
                                    <ul class="list-disc list-inside ml-4">
                                        <li>At least 8 characters</li>
                                        <li>One uppercase letter</li>
                                        <li>One lowercase letter</li>
                                        <li>One number</li>
                                        <li>One special character</li>
                                    </ul>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Confirm New Password
                                </label>
                                <div class="relative">
                                    <input 
                                        id="password_confirmation" 
                                        name="password_confirmation" 
                                        type="password" 
                                        class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-300"
                                        placeholder="Confirm password"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="togglePassword('password_confirmation')" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                    >
                                        <i id="password_confirmation-toggle-icon" class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="border-t pt-6">
                        <div class="flex flex-col md:flex-row gap-4 justify-end">
                            <a href="{{ route('admin.users') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-300 text-center">
                                Cancel
                            </a>
                            <button 
                                type="submit" 
                                class="btn-medical px-8 py-3"
                            >
                                <i class="fas fa-save mr-2"></i>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(fieldId + '-toggle-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // User type descriptions
    const userTypeDescriptions = {
        'admin': 'Full system access with user management capabilities',
        'doctor': 'Access to patient records, appointments, and medical management',
        'nurse': 'Patient care access with medical record updates',
        'staff': 'Administrative access for appointments and basic operations',
        'patient': 'Personal health record access and appointment booking'
    };

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('user_type').dispatchEvent(new Event('change'));
    });

    document.getElementById('user_type').addEventListener('change', function() {
        const selectedType = this.value;
        const infoDiv = document.getElementById('user-type-info');
        const descriptionElement = document.getElementById('user-type-description');
        
        if (selectedType && userTypeDescriptions[selectedType]) {
            descriptionElement.textContent = userTypeDescriptions[selectedType];
            infoDiv.classList.remove('hidden');
        } else {
            infoDiv.classList.add('hidden');
        }
    });

    // Age validation based on birth date
    document.getElementById('birth_date').addEventListener('change', function() {
        const birthDate = new Date(this.value);
        const today = new Date();
        const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));
        
        if (age > 0 && age <= 120) {
            document.getElementById('age').value = age;
        }
    });

    // Password strength validation
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password),
            special: /[@$!%*?&]/.test(password)
        };

        let strength = Object.values(requirements).filter(Boolean).length;
        
        this.style.borderColor = strength < 3 ? '#ef4444' : strength < 5 ? '#f59e0b' : '#10b981';
    });

    // Confirm password validation
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;
        
        this.style.borderColor = password === confirmPassword ? '#10b981' : '#ef4444';
    });
</script>
@endpush
@endsection
