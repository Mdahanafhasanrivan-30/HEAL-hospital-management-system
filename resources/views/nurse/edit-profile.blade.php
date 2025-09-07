<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Nurse Dashboard - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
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
                    <span class="text-white ml-4 text-sm">Nurse Profile</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('nurse.dashboard') }}" class="text-white hover:text-gray-200">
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
            <h1 class="text-3xl font-bold text-gray-900">Edit Nurse Profile</h1>
            <p class="text-gray-600 mt-2">Update your professional nursing information and credentials</p>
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
            <form method="POST" action="{{ route('nurse.profile.update') }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" required>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" required>
                        </div>

                        <div>
                            <label for="contact_no" class="block text-sm font-medium text-gray-700">Contact Number</label>
                            <input type="text" id="contact_no" name="contact_no" value="{{ old('contact_no', Auth::user()->contact_no) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                            <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', Auth::user()->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', Auth::user()->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', Auth::user()->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                            <input type="number" id="age" name="age" value="{{ old('age', Auth::user()->age) }}" min="18" max="70"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="birth_date" class="block text-sm font-medium text-gray-700">Birth Date</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', Auth::user()->birth_date ? Auth::user()->birth_date->format('Y-m-d') : '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- Professional Information Section -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Professional Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="license_number" class="block text-sm font-medium text-gray-700">Nursing License Number</label>
                            <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $nurseProfile->license_number ?? '') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" required>
                        </div>

                        <div>
                            <label for="specialization" class="block text-sm font-medium text-gray-700">Specialization</label>
                            <select id="specialization" name="specialization" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Specialization</option>
                                <option value="Critical Care" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Critical Care' ? 'selected' : '' }}>Critical Care</option>
                                <option value="Emergency" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Emergency' ? 'selected' : '' }}>Emergency</option>
                                <option value="Pediatric" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Pediatric' ? 'selected' : '' }}>Pediatric</option>
                                <option value="Surgical" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Surgical' ? 'selected' : '' }}>Surgical</option>
                                <option value="Medical-Surgical" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Medical-Surgical' ? 'selected' : '' }}>Medical-Surgical</option>
                                <option value="Oncology" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Oncology' ? 'selected' : '' }}>Oncology</option>
                                <option value="Cardiology" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                                <option value="Mental Health" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Mental Health' ? 'selected' : '' }}>Mental Health</option>
                                <option value="Geriatric" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Geriatric' ? 'selected' : '' }}>Geriatric</option>
                                <option value="Labor & Delivery" {{ old('specialization', $nurseProfile->specialization ?? '') == 'Labor & Delivery' ? 'selected' : '' }}>Labor & Delivery</option>
                            </select>
                        </div>

                        <div>
                            <label for="years_of_experience" class="block text-sm font-medium text-gray-700">Years of Experience</label>
                            <input type="number" id="years_of_experience" name="years_of_experience" value="{{ old('years_of_experience', $nurseProfile->years_of_experience ?? '') }}" 
                                   min="0" max="50" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                            <select id="department" name="department" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Department</option>
                                <option value="Emergency" {{ old('department', $nurseProfile->department ?? '') == 'Emergency' ? 'selected' : '' }}>Emergency</option>
                                <option value="ICU" {{ old('department', $nurseProfile->department ?? '') == 'ICU' ? 'selected' : '' }}>ICU</option>
                                <option value="Surgery" {{ old('department', $nurseProfile->department ?? '') == 'Surgery' ? 'selected' : '' }}>Surgery</option>
                                <option value="Pediatrics" {{ old('department', $nurseProfile->department ?? '') == 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                                <option value="Maternity" {{ old('department', $nurseProfile->department ?? '') == 'Maternity' ? 'selected' : '' }}>Maternity</option>
                                <option value="Cardiology" {{ old('department', $nurseProfile->department ?? '') == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                                <option value="Oncology" {{ old('department', $nurseProfile->department ?? '') == 'Oncology' ? 'selected' : '' }}>Oncology</option>
                                <option value="Neurology" {{ old('department', $nurseProfile->department ?? '') == 'Neurology' ? 'selected' : '' }}>Neurology</option>
                                <option value="General Medicine" {{ old('department', $nurseProfile->department ?? '') == 'General Medicine' ? 'selected' : '' }}>General Medicine</option>
                            </select>
                        </div>

                        <div>
                            <label for="shift_preference" class="block text-sm font-medium text-gray-700">Shift Preference</label>
                            <select id="shift_preference" name="shift_preference" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                <option value="">Select Shift</option>
                                <option value="day" {{ old('shift_preference', $nurseProfile->shift_preference ?? '') == 'day' ? 'selected' : '' }}>Day Shift</option>
                                <option value="night" {{ old('shift_preference', $nurseProfile->shift_preference ?? '') == 'night' ? 'selected' : '' }}>Night Shift</option>
                                <option value="rotating" {{ old('shift_preference', $nurseProfile->shift_preference ?? '') == 'rotating' ? 'selected' : '' }}>Rotating</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="certifications" class="block text-sm font-medium text-gray-700">Certifications</label>
                        <textarea id="certifications" name="certifications" rows="3" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" 
                                  placeholder="e.g., BLS, ACLS, PALS, CCRN">{{ old('certifications', $nurseProfile->certifications ?? '') }}</textarea>
                    </div>

                    <div class="mt-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700">Professional Bio</label>
                        <textarea id="bio" name="bio" rows="4" 
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500" 
                                  placeholder="Brief description of your nursing expertise and patient care philosophy">{{ old('bio', $nurseProfile->bio ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('nurse.dashboard') }}" 
                       class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <i class="fas fa-save mr-2"></i>
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
