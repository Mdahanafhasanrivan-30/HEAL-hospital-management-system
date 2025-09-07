<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff Profile - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #374151; }
        .form-input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; }
        .form-input:focus { box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.5); border-color: #8b5cf6; outline: none; }
        .form-textarea { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; resize: vertical; }
        .form-textarea:focus { box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.5); border-color: #8b5cf6; outline: none; }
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
                    <span class="text-white ml-4 text-sm">Edit Staff Profile</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('staff.dashboard') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                    <span class="text-white">{{ Auth::user()->name }}</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Edit Staff Profile</h1>
            <p class="text-gray-600 mt-2">Update your professional information and employment details</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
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

        <!-- Profile Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('staff.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">
                            <i class="fas fa-user text-purple-600 mr-2"></i>
                            Basic Information
                        </h3>
                    </div>

                    <!-- Employee ID -->
                    <div class="form-group">
                        <label for="employee_id" class="form-label">
                            <i class="fas fa-id-badge text-gray-500 mr-2"></i>
                            Employee ID *
                        </label>
                        <input 
                            type="text" 
                            id="employee_id" 
                            name="employee_id" 
                            class="form-input @error('employee_id') border-red-500 @enderror" 
                            value="{{ old('employee_id', $staffProfile->employee_id ?? '') }}"
                            placeholder="e.g., STF001"
                            required
                        >
                        @error('employee_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Department -->
                    <div class="form-group">
                        <label for="department" class="form-label">
                            <i class="fas fa-building text-gray-500 mr-2"></i>
                            Department *
                        </label>
                        <select 
                            id="department" 
                            name="department" 
                            class="form-input @error('department') border-red-500 @enderror"
                            required
                        >
                            <option value="">Select Department</option>
                            <option value="Administration" {{ old('department', $staffProfile->department ?? '') == 'Administration' ? 'selected' : '' }}>Administration</option>
                            <option value="Human Resources" {{ old('department', $staffProfile->department ?? '') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                            <option value="Finance" {{ old('department', $staffProfile->department ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="IT Support" {{ old('department', $staffProfile->department ?? '') == 'IT Support' ? 'selected' : '' }}>IT Support</option>
                            <option value="Maintenance" {{ old('department', $staffProfile->department ?? '') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="Security" {{ old('department', $staffProfile->department ?? '') == 'Security' ? 'selected' : '' }}>Security</option>
                            <option value="Housekeeping" {{ old('department', $staffProfile->department ?? '') == 'Housekeeping' ? 'selected' : '' }}>Housekeeping</option>
                            <option value="Food Services" {{ old('department', $staffProfile->department ?? '') == 'Food Services' ? 'selected' : '' }}>Food Services</option>
                            <option value="Medical Records" {{ old('department', $staffProfile->department ?? '') == 'Medical Records' ? 'selected' : '' }}>Medical Records</option>
                            <option value="Quality Assurance" {{ old('department', $staffProfile->department ?? '') == 'Quality Assurance' ? 'selected' : '' }}>Quality Assurance</option>
                        </select>
                        @error('department')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Position -->
                    <div class="form-group">
                        <label for="position" class="form-label">
                            <i class="fas fa-briefcase text-gray-500 mr-2"></i>
                            Position *
                        </label>
                        <input 
                            type="text" 
                            id="position" 
                            name="position" 
                            class="form-input @error('position') border-red-500 @enderror" 
                            value="{{ old('position', $staffProfile->position ?? '') }}"
                            placeholder="e.g., Administrative Assistant"
                            required
                        >
                        @error('position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hire Date -->
                    <div class="form-group">
                        <label for="hire_date" class="form-label">
                            <i class="fas fa-calendar text-gray-500 mr-2"></i>
                            Hire Date
                        </label>
                        <input 
                            type="date" 
                            id="hire_date" 
                            name="hire_date" 
                            class="form-input @error('hire_date') border-red-500 @enderror" 
                            value="{{ old('hire_date', $staffProfile->hire_date ?? '') }}"
                        >
                        @error('hire_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Employment Details -->
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">
                            <i class="fas fa-briefcase text-purple-600 mr-2"></i>
                            Employment Details
                        </h3>
                    </div>

                    <!-- Salary -->
                    <div class="form-group">
                        <label for="salary" class="form-label">
                            <i class="fas fa-dollar-sign text-gray-500 mr-2"></i>
                            Monthly Salary
                        </label>
                        <input 
                            type="number" 
                            id="salary" 
                            name="salary" 
                            class="form-input @error('salary') border-red-500 @enderror" 
                            value="{{ old('salary', $staffProfile->salary ?? '') }}"
                            placeholder="e.g., 50000"
                            step="0.01"
                            min="0"
                        >
                        @error('salary')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Work Schedule -->
                    <div class="form-group">
                        <label for="work_schedule" class="form-label">
                            <i class="fas fa-clock text-gray-500 mr-2"></i>
                            Work Schedule
                        </label>
                        <select 
                            id="work_schedule" 
                            name="work_schedule" 
                            class="form-input @error('work_schedule') border-red-500 @enderror"
                        >
                            <option value="">Select Schedule</option>
                            <option value="Full-time (9 AM - 5 PM)" {{ old('work_schedule', $staffProfile->work_schedule ?? '') == 'Full-time (9 AM - 5 PM)' ? 'selected' : '' }}>Full-time (9 AM - 5 PM)</option>
                            <option value="Part-time (Morning)" {{ old('work_schedule', $staffProfile->work_schedule ?? '') == 'Part-time (Morning)' ? 'selected' : '' }}>Part-time (Morning)</option>
                            <option value="Part-time (Evening)" {{ old('work_schedule', $staffProfile->work_schedule ?? '') == 'Part-time (Evening)' ? 'selected' : '' }}>Part-time (Evening)</option>
                            <option value="Night Shift" {{ old('work_schedule', $staffProfile->work_schedule ?? '') == 'Night Shift' ? 'selected' : '' }}>Night Shift</option>
                            <option value="Flexible Hours" {{ old('work_schedule', $staffProfile->work_schedule ?? '') == 'Flexible Hours' ? 'selected' : '' }}>Flexible Hours</option>
                        </select>
                        @error('work_schedule')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Skills -->
                    <div class="md:col-span-2 form-group">
                        <label for="skills" class="form-label">
                            <i class="fas fa-star text-gray-500 mr-2"></i>
                            Skills & Competencies
                        </label>
                        <textarea 
                            id="skills" 
                            name="skills" 
                            rows="3" 
                            class="form-textarea @error('skills') border-red-500 @enderror"
                            placeholder="List your key skills and competencies (e.g., Computer proficiency, Communication, Problem-solving, Time management)"
                        >{{ old('skills', $staffProfile->skills ?? '') }}</textarea>
                        @error('skills')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bio -->
                    <div class="md:col-span-2 form-group">
                        <label for="bio" class="form-label">
                            <i class="fas fa-user-edit text-gray-500 mr-2"></i>
                            Professional Bio
                        </label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            rows="4" 
                            class="form-textarea @error('bio') border-red-500 @enderror"
                            placeholder="Write a brief professional biography about yourself, your role, and contributions to the hospital"
                        >{{ old('bio', $staffProfile->bio ?? '') }}</textarea>
                        @error('bio')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('staff.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-save mr-2"></i>
                        Update Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Information -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Profile Guidelines</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Employee ID and Department are required fields</li>
                            <li>Keep your skills updated to reflect your current capabilities</li>
                            <li>Your bio helps colleagues understand your role and expertise</li>
                            <li>Salary information is confidential and only visible to HR</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
