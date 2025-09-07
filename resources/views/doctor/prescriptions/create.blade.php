<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Prescription - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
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
                    <span class="text-white ml-4 text-sm">Issue Prescription</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('doctor.appointments') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Appointments
                    </a>
                    <span class="text-white">Dr. {{ Auth::user()->name }}</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Issue Prescription</h1>
            <p class="text-gray-600 mt-2">Create a prescription for completed appointment</p>
        </div>

        <!-- Patient Information Card -->
        <div class="bg-white rounded-lg shadow mb-6 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>Patient Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $appointment->patient->name }}</h3>
                            <p class="text-sm text-gray-600">Patient ID: {{ $appointment->patient->id }}</p>
                        </div>
                    </div>
                    @if($appointment->patient->patientProfile)
                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex items-center">
                            <i class="fas fa-birthday-cake text-orange-500 mr-2 w-4"></i>
                            <span><strong>Age:</strong> 
                                @if($appointment->patient->birth_date)
                                    {{ \Carbon\Carbon::parse($appointment->patient->birth_date)->age }} years
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-venus-mars text-purple-500 mr-2 w-4"></i>
                            <span><strong>Gender:</strong> {{ $appointment->patient->gender ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-tint text-red-500 mr-2 w-4"></i>
                            <span><strong>Blood Group:</strong> {{ $appointment->patient->patientProfile->blood_group ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-green-500 mr-2 w-4"></i>
                            <span><strong>Contact:</strong> {{ $appointment->patient->contact_no ?? 'N/A' }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Appointment Details</h4>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-blue-500 mr-2 w-4"></i>
                            <span><strong>Date:</strong> {{ $appointment->appointment_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-purple-500 mr-2 w-4"></i>
                            <span><strong>Time:</strong> {{ $appointment->appointment_time->format('h:i A') }}</span>
                        </div>
                        @if($appointment->reason)
                        <div class="flex items-start">
                            <i class="fas fa-notes-medical text-indigo-500 mr-2 w-4 mt-0.5"></i>
                            <span><strong>Visit Reason:</strong> {{ $appointment->reason }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Prescription Form -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">
                    <i class="fas fa-prescription-bottle-alt text-green-600 mr-2"></i>Prescription Details
                </h2>
            </div>
            
            <form method="POST" action="{{ route('doctor.prescriptions.store', $appointment->id) }}" class="p-6">
                @csrf
                
                <!-- Diagnosis -->
                <div class="mb-6">
                    <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-stethoscope text-blue-500 mr-1"></i>Diagnosis <span class="text-red-500">*</span>
                    </label>
                    <textarea id="diagnosis" name="diagnosis" rows="4" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter patient diagnosis...">{{ old('diagnosis') }}</textarea>
                    @error('diagnosis')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Advised Tests -->
                <div class="mb-6">
                    <label for="advised_tests" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-flask text-purple-500 mr-1"></i>Advised Tests
                    </label>
                    <textarea id="advised_tests" name="advised_tests" rows="3"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="List any recommended tests or lab work...">{{ old('advised_tests') }}</textarea>
                    @error('advised_tests')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Therapy Type and Session -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="therapy_type" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-hand-holding-medical text-green-500 mr-1"></i>Therapy Type
                        </label>
                        <input type="text" id="therapy_type" name="therapy_type" value="{{ old('therapy_type') }}"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., Physical therapy, Occupational therapy">
                        @error('therapy_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="therapy_session" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-check text-orange-500 mr-1"></i>Therapy Sessions
                        </label>
                        <input type="text" id="therapy_session" name="therapy_session" value="{{ old('therapy_session') }}"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., 3 sessions per week, 6 weeks">
                        @error('therapy_session')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Revisit Date -->
                <div class="mb-6">
                    <label for="revisit_date" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-plus text-red-500 mr-1"></i>Revisit Date
                    </label>
                    <input type="date" id="revisit_date" name="revisit_date" value="{{ old('revisit_date') }}"
                        min="{{ date('Y-m-d') }}"
                        class="w-full md:w-1/2 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('revisit_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-1">Optional: Schedule a follow-up appointment</p>
                </div>

                <!-- Additional Notes -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note text-yellow-500 mr-1"></i>Additional Notes
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Any additional instructions or notes for the patient...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('doctor.appointments') }}" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" 
                        class="inline-flex items-center px-6 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-file-medical mr-2"></i>Issue Prescription
                    </button>
                </div>
            </form>
        </div>

        <!-- Health Message -->
        <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-heartbeat text-green-600 text-xl mr-3"></i>
                <div>
                    <h3 class="text-green-800 font-semibold">We are here for your health care</h3>
                    <p class="text-green-700 text-sm">Providing comprehensive medical prescriptions for better patient care and recovery.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
