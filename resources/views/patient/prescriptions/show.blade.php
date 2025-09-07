<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Prescription - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
        .prescription-header { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="medical-gradient shadow-lg no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-heartbeat text-white text-2xl mr-3"></i>
                    <span class="text-white text-xl font-bold">HEAL&SMILE</span>
                    <span class="text-white ml-4 text-sm">My Prescription</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('patient.dashboard') }}" class="text-white hover:text-gray-200">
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
        <div class="mb-8 no-print">
            <h1 class="text-3xl font-bold text-gray-900">My Prescription</h1>
            <p class="text-gray-600 mt-2">View your medical prescription details</p>
        </div>

        <!-- Action Buttons -->
        <div class="mb-6 flex space-x-4 no-print">
            <button onclick="window.print()" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-print mr-2"></i>Print Prescription
            </button>
            <a href="{{ route('patient.appointments') }}" 
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-calendar mr-2"></i>View Appointments
            </a>
        </div>

        <!-- Prescription Document -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="prescription-header text-white px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold flex items-center">
                            <i class="fas fa-heartbeat mr-3"></i>HEAL&SMILE
                        </h1>
                        <p class="text-green-100 mt-1">Medical Prescription</p>
                    </div>
                    <div class="text-right">
                        <p class="text-green-100">Date: {{ $prescription->created_at->format('M d, Y') }}</p>
                        <p class="text-green-100">Prescription ID: #{{ $prescription->id }}</p>
                    </div>
                </div>
            </div>

            <div class="px-8 py-6">
                <!-- Doctor Information -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-user-md text-blue-600 mr-2"></i>Prescribed By
                    </h2>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900">Dr. {{ $appointment->doctor->name }}</h3>
                        @if($appointment->doctor->doctorProfile)
                        <p class="text-sm text-gray-700">{{ $appointment->doctor->doctorProfile->specialization ?? 'General Practitioner' }}</p>
                        <p class="text-sm text-gray-600">{{ $appointment->doctor->doctorProfile->hospital ?? 'HEAL&SMILE Medical Center' }}</p>
                        @endif
                        <p class="text-sm text-gray-600">{{ $appointment->doctor->email }}</p>
                    </div>
                </div>

                <!-- Patient Information -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-user text-green-600 mr-2"></i>Patient Information
                    </h2>
                    <div class="bg-green-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm"><strong>Name:</strong> {{ $appointment->patient->name }}</p>
                                <p class="text-sm"><strong>Patient ID:</strong> {{ $appointment->patient->id }}</p>
                                @if($appointment->patient->birth_date)
                                <p class="text-sm"><strong>Age:</strong> {{ \Carbon\Carbon::parse($appointment->patient->birth_date)->age }} years</p>
                                @endif
                                <p class="text-sm"><strong>Gender:</strong> {{ $appointment->patient->gender ?? 'N/A' }}</p>
                            </div>
                            <div>
                                @if($appointment->patient->patientProfile)
                                <p class="text-sm"><strong>Blood Group:</strong> {{ $appointment->patient->patientProfile->blood_group ?? 'N/A' }}</p>
                                @endif
                                <p class="text-sm"><strong>Contact:</strong> {{ $appointment->patient->contact_no ?? 'N/A' }}</p>
                                <p class="text-sm"><strong>Appointment Date:</strong> {{ $appointment->appointment_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Diagnosis -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-stethoscope text-red-600 mr-2"></i>Diagnosis
                    </h2>
                    <div class="bg-red-50 rounded-lg p-4">
                        <p class="text-gray-800">{{ $prescription->diagnosis }}</p>
                    </div>
                </div>

                <!-- Advised Tests -->
                @if($prescription->advised_tests)
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-flask text-purple-600 mr-2"></i>Advised Tests
                    </h2>
                    <div class="bg-purple-50 rounded-lg p-4">
                        <p class="text-gray-800">{{ $prescription->advised_tests }}</p>
                    </div>
                </div>
                @endif

                <!-- Therapy Information -->
                @if($prescription->therapy_type || $prescription->therapy_session)
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-hand-holding-medical text-indigo-600 mr-2"></i>Therapy Information
                    </h2>
                    <div class="bg-indigo-50 rounded-lg p-4">
                        @if($prescription->therapy_type)
                        <p class="text-sm mb-2"><strong>Therapy Type:</strong> {{ $prescription->therapy_type }}</p>
                        @endif
                        @if($prescription->therapy_session)
                        <p class="text-sm"><strong>Sessions:</strong> {{ $prescription->therapy_session }}</p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Revisit Date -->
                @if($prescription->revisit_date)
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-calendar-plus text-orange-600 mr-2"></i>Next Appointment
                    </h2>
                    <div class="bg-orange-50 rounded-lg p-4">
                        <p class="text-gray-800 font-semibold">{{ \Carbon\Carbon::parse($prescription->revisit_date)->format('l, F d, Y') }}</p>
                        <p class="text-sm text-gray-600">Please schedule your follow-up appointment for this date</p>
                    </div>
                </div>
                @endif

                <!-- Additional Notes -->
                @if($prescription->notes)
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-sticky-note text-yellow-600 mr-2"></i>Additional Notes
                    </h2>
                    <div class="bg-yellow-50 rounded-lg p-4">
                        <p class="text-gray-800">{{ $prescription->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Footer -->
                <div class="border-t border-gray-200 pt-6 mt-8">
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <div>
                            <p><strong>Generated on:</strong> {{ $prescription->created_at->format('F d, Y h:i A') }}</p>
                            <p><strong>Digital Signature:</strong> Dr. {{ $appointment->doctor->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-green-600">HEAL&SMILE Medical Center</p>
                            <p>We are here for your health care</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Message -->
        <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-4 no-print">
            <div class="flex items-center">
                <i class="fas fa-heartbeat text-green-600 text-xl mr-3"></i>
                <div>
                    <h3 class="text-green-800 font-semibold">We are here for your health care</h3>
                    <p class="text-green-700 text-sm">Keep this prescription safe and follow the doctor's instructions carefully. Contact us if you have any questions.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
