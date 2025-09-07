<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Doctor Dashboard - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="medical-gradient shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-heartbeat text-white text-2xl mr-3"></i>
                    <span class="text-white text-xl font-bold">HEAL&SMILE</span>
                    <span class="text-white ml-4 text-sm">Doctor Profile</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('doctor.dashboard') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white hover:text-gray-200">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Doctor Profile</h1>
            <p class="text-gray-600 mt-2">Update your professional information and credentials</p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg">
            <form method="POST" action="{{ route('doctor.profile.update') }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        </div>

                        <div>
                            <label for="contact_no" class="block text-sm font-medium text-gray-700">Contact Number</label>
                            <input type="text" id="contact_no" name="contact_no" value="{{ old('contact_no', Auth::user()->contact_no) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                            <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', Auth::user()->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', Auth::user()->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', Auth::user()->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                            <input type="number" id="age" name="age" value="{{ old('age', Auth::user()->age) }}" min="25" max="100"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="birth_date" class="block text-sm font-medium text-gray-700">Birth Date</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', Auth::user()->birth_date ? Auth::user()->birth_date->format('Y-m-d') : '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- Professional Information Section -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Professional Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="specialization" class="block text-sm font-medium text-gray-700">Specialization</label>
                            <select id="specialization" name="specialization" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Select Specialization</option>
                                <option value="Cardiology" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                                <option value="Dermatology" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Dermatology' ? 'selected' : '' }}>Dermatology</option>
                                <option value="Emergency Medicine" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Emergency Medicine' ? 'selected' : '' }}>Emergency Medicine</option>
                                <option value="Family Medicine" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Family Medicine' ? 'selected' : '' }}>Family Medicine</option>
                                <option value="Internal Medicine" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Internal Medicine' ? 'selected' : '' }}>Internal Medicine</option>
                                <option value="Neurology" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Neurology' ? 'selected' : '' }}>Neurology</option>
                                <option value="Oncology" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Oncology' ? 'selected' : '' }}>Oncology</option>
                                <option value="Orthopedics" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Orthopedics' ? 'selected' : '' }}>Orthopedics</option>
                                <option value="Pediatrics" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                                <option value="Psychiatry" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Psychiatry' ? 'selected' : '' }}>Psychiatry</option>
                                <option value="Radiology" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Radiology' ? 'selected' : '' }}>Radiology</option>
                                <option value="Surgery" {{ old('specialization', $doctorProfile->specialization ?? '') == 'Surgery' ? 'selected' : '' }}>Surgery</option>
                            </select>
                        </div>

                        <div>
                            <label for="license_number" class="block text-sm font-medium text-gray-700">Medical License Number</label>
                            <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $doctorProfile->license_number ?? '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        </div>

                        <div>
                            <label for="years_of_experience" class="block text-sm font-medium text-gray-700">Years of Experience</label>
                            <input type="number" id="years_of_experience" name="years_of_experience" value="{{ old('years_of_experience', $doctorProfile->years_of_experience ?? '') }}" 
                                   min="0" max="50" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="consultation_fee" class="block text-sm font-medium text-gray-700">Consultation Fee (BDT)</label>
                            <input type="number" id="consultation_fee" name="consultation_fee" value="{{ old('consultation_fee', $doctorProfile->consultation_fee ?? '') }}" 
                                   min="0" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="qualifications" class="block text-sm font-medium text-gray-700">Qualifications</label>
                        <textarea id="qualifications" name="qualifications" rows="3" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                                  placeholder="e.g., MBBS, MD, Fellowship details">{{ old('qualifications', $doctorProfile->qualifications ?? '') }}</textarea>
                    </div>

                    <div class="mt-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700">Professional Bio</label>
                        <textarea id="bio" name="bio" rows="4" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                                  placeholder="Brief description of your medical expertise and approach to patient care">{{ old('bio', $doctorProfile->bio ?? '') }}</textarea>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- Schedule Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Schedule Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="available_days" class="block text-sm font-medium text-gray-700">Available Days</label>
                            <input type="text" id="available_days" name="available_days" value="{{ old('available_days', $doctorProfile->available_days ?? '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                                   placeholder="e.g., Monday, Wednesday, Friday">
                        </div>

                        <div>
                            <label for="available_hours" class="block text-sm font-medium text-gray-700">Available Hours</label>
                            <input type="text" id="available_hours" name="available_hours" value="{{ old('available_hours', $doctorProfile->available_hours ?? '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                                   placeholder="e.g., 9:00 AM - 5:00 PM">
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('doctor.dashboard') }}" 
                       class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i>
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
