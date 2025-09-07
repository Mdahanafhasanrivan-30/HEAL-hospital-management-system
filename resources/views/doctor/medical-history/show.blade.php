<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Medical History - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .info-card { border-left: 4px solid #3b82f6; }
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
                    <span class="text-white ml-4 text-sm">Patient Medical History</span>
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

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Patient Medical History</h1>
            <p class="text-gray-600 mt-2">Complete medical information for {{ $patient->name }}</p>
        </div>

        <!-- Error Message -->
        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Patient Information Card -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user text-blue-500 mr-2"></i>
                        Patient Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Full Name</p>
                            <p class="font-semibold text-gray-900">{{ $patient->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-900">{{ $patient->email }}</p>
                        </div>
                        @if($patient->age)
                        <div>
                            <p class="text-sm text-gray-600">Age</p>
                            <p class="font-semibold text-gray-900">{{ $patient->age }} years</p>
                        </div>
                        @endif
                        @if($patient->gender)
                        <div>
                            <p class="text-sm text-gray-600">Gender</p>
                            <p class="font-semibold text-gray-900">{{ ucfirst($patient->gender) }}</p>
                        </div>
                        @endif
                        @if($patient->contact_no)
                        <div>
                            <p class="text-sm text-gray-600">Contact</p>
                            <p class="font-semibold text-gray-900">{{ $patient->contact_no }}</p>
                        </div>
                        @endif
                        @if($patient->birth_date)
                        <div>
                            <p class="text-sm text-gray-600">Date of Birth</p>
                            <p class="font-semibold text-gray-900">{{ $patient->birth_date->format('M d, Y') }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                @if($medicalHistory && $medicalHistory->hasContent())
                    <!-- Medical History Content -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-semibold text-gray-900">
                                <i class="fas fa-file-medical text-blue-500 mr-2"></i>
                                Medical History Details
                            </h2>
                            <div class="flex space-x-2">
                                <a href="{{ route('doctor.medical-history.printable', $patient->id) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="fas fa-print mr-1"></i> Print
                                </a>
                            </div>
                        </div>

                        <!-- Medical History Fields -->
                        <div class="space-y-6">
                            @if($medicalHistory->chief_complaint)
                            <div class="info-card bg-blue-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-clipboard-list text-blue-600 mr-2"></i>
                                    Chief Complaint
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->chief_complaint }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->present_illness)
                            <div class="info-card bg-yellow-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-thermometer text-yellow-600 mr-2"></i>
                                    Present Illness
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->present_illness }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->past_medical_history)
                            <div class="info-card bg-purple-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-history text-purple-600 mr-2"></i>
                                    Past Medical History
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->past_medical_history }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->past_surgical_history)
                            <div class="info-card bg-red-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-cut text-red-600 mr-2"></i>
                                    Past Surgical History
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->past_surgical_history }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->family_medical_history)
                            <div class="info-card bg-indigo-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-users text-indigo-600 mr-2"></i>
                                    Family Medical History
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->family_medical_history }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->social_history)
                            <div class="info-card bg-pink-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-user-friends text-pink-600 mr-2"></i>
                                    Social History
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->social_history }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->allergies)
                            <div class="info-card bg-orange-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                                    Allergies
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->allergies }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->current_medications)
                            <div class="info-card bg-teal-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-pills text-teal-600 mr-2"></i>
                                    Current Medications
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->current_medications }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->immunization_history)
                            <div class="info-card bg-cyan-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-syringe text-cyan-600 mr-2"></i>
                                    Immunization History
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->immunization_history }}</p>
                            </div>
                            @endif

                            @if($medicalHistory->review_of_systems)
                            <div class="info-card bg-gray-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-stethoscope text-gray-600 mr-2"></i>
                                    Review of Systems
                                </h3>
                                <p class="text-gray-700">{{ $medicalHistory->review_of_systems }}</p>
                            </div>
                            @endif
                        </div>

                        @if($medicalHistory->last_updated_by_patient)
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i>
                                Last updated by patient: {{ $medicalHistory->last_updated_by_patient->format('M d, Y \a\t h:i A') }}
                            </p>
                        </div>
                        @endif
                    </div>
                @else
                    <!-- No Medical History -->
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                            <i class="fas fa-file-medical text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Medical History Available</h3>
                        <p class="text-gray-500">This patient has not yet provided their medical history information.</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Uploaded File -->
                @if($medicalHistory && $medicalHistory->uploaded_file_path)
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-file-upload text-blue-500 mr-2"></i>
                        Patient's Medical Documents
                    </h3>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt text-gray-400 text-2xl mr-3"></i>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $medicalHistory->uploaded_file_name }}</p>
                                <p class="text-xs text-gray-500">Medical Document</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('doctor.medical-history.download-file', $patient->id) }}" class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-download mr-1"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        @if($medicalHistory && $medicalHistory->hasContent())
                        <a href="{{ route('doctor.medical-history.printable', $patient->id) }}" target="_blank" class="block w-full text-left px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg transition-colors">
                            <i class="fas fa-print mr-2"></i>
                            Print Medical History
                        </a>
                        @endif
                        <a href="{{ route('doctor.appointments') }}" class="block w-full text-left px-4 py-2 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg transition-colors">
                            <i class="fas fa-calendar-check mr-2"></i>
                            View All Appointments
                        </a>
                        <a href="{{ route('doctor.dashboard') }}" class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg transition-colors">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>

                <!-- Medical History Summary -->
                @if($medicalHistory && $medicalHistory->hasContent())
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-bar text-green-500 mr-2"></i>
                        History Summary
                    </h3>
                    <div class="space-y-3">
                        @if($medicalHistory->allergies)
                        <div class="flex items-center p-2 bg-orange-50 rounded">
                            <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                            <span class="text-sm text-orange-700 font-medium">Has Known Allergies</span>
                        </div>
                        @endif
                        @if($medicalHistory->current_medications)
                        <div class="flex items-center p-2 bg-blue-50 rounded">
                            <i class="fas fa-pills text-blue-500 mr-2"></i>
                            <span class="text-sm text-blue-700 font-medium">On Current Medications</span>
                        </div>
                        @endif
                        @if($medicalHistory->past_surgical_history)
                        <div class="flex items-center p-2 bg-red-50 rounded">
                            <i class="fas fa-cut text-red-500 mr-2"></i>
                            <span class="text-sm text-red-700 font-medium">Previous Surgeries</span>
                        </div>
                        @endif
                        @if($medicalHistory->family_medical_history)
                        <div class="flex items-center p-2 bg-purple-50 rounded">
                            <i class="fas fa-users text-purple-500 mr-2"></i>
                            <span class="text-sm text-purple-700 font-medium">Family Medical History</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
