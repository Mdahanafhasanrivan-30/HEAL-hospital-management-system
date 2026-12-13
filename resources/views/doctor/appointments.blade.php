<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Appointments - HEAL&SMILE</title>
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
                    <span class="text-white ml-4 text-sm">Patient Appointments</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('doctor.medical-tests') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-vial mr-2"></i>Medical Tests
                    </a>
                    <a href="{{ route('doctor.dashboard') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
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
            <h1 class="text-3xl font-bold text-gray-900">Patient Appointments</h1>
            <p class="text-gray-600 mt-2">Manage your scheduled patient consultations</p>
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

        <!-- Appointments List -->
        @if($appointments->count() > 0)
        <div class="space-y-6">
            @foreach($appointments as $appointment)
            <div class="bg-white rounded-lg shadow card-hover overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <!-- Patient Information -->
                        <div class="flex-1">
                            <div class="flex items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-blue-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $appointment->patient->name }}</h3>
                                    <p class="text-sm text-gray-600">Patient ID: {{ $appointment->patient->id }}</p>
                                </div>
                            </div>

                            <!-- Patient Details -->
                            @if($appointment->patient->patientProfile)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-birthday-cake text-orange-500 mr-2"></i>
                                    <span><strong>Age:</strong> 
                                        @if($appointment->patient->birth_date)
                                            {{ $appointment->patient->birth_date->age }} years
                                        @elseif($appointment->patient->age)
                                            {{ $appointment->patient->age }} years
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-tint text-red-500 mr-2"></i>
                                    <span><strong>Blood Group:</strong> {{ $appointment->patient->patientProfile->blood_group ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-phone text-green-500 mr-2"></i>
                                    <span><strong>Phone:</strong> {{ $appointment->patient->contact_no ?? 'N/A' }}</span>
                                </div>
                            </div>
                            @endif

                            <!-- Appointment Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-calendar text-blue-500 mr-2"></i>
                                    <span><strong>Date:</strong> {{ $appointment->appointment_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-clock text-purple-500 mr-2"></i>
                                    <span><strong>Time:</strong> {{ $appointment->appointment_time->format('h:i A') }}</span>
                                </div>
                            </div>

                            @if($appointment->description)
                            <div class="mb-4">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-notes-medical text-indigo-500 mr-2"></i>
                                    <strong>Purpose:</strong> {{ $appointment->description }}
                                </p>
                            </div>
                            @endif

                            <!-- Medical History -->
                            @if($appointment->patient->patientProfile && $appointment->patient->patientProfile->medical_history)
                            <div class="mb-4">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-file-medical text-red-500 mr-2"></i>
                                    <strong>Medical History:</strong> {{ Str::limit($appointment->patient->patientProfile->medical_history, 100) }}
                                </p>
                            </div>
                            @endif

                            <!-- Status Indicators -->
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="flex items-center text-sm">
                                    @if($appointment->patient_attended)
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        <span class="text-green-700">Patient attended</span>
                                    @else
                                        <i class="fas fa-circle text-gray-300 mr-2"></i>
                                        <span class="text-gray-500">Patient not attended</span>
                                    @endif
                                </div>
                                <div class="flex items-center text-sm">
                                    @if($appointment->doctor_visited)
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        <span class="text-green-700">Visit confirmed</span>
                                    @else
                                        <i class="fas fa-circle text-gray-300 mr-2"></i>
                                        <span class="text-gray-500">Visit not confirmed</span>
                                    @endif
                                </div>
                                <div class="flex items-center text-sm">
                                    <a href="{{ route('doctor.medical-history.show', $appointment->patient->id) }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                                        <i class="fas fa-file-medical mr-1"></i>
                                        <span>Medical History</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="flex-shrink-0 ml-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if($appointment->status == 'prescribed') bg-purple-100 text-purple-800
                                @elseif($appointment->status == 'completed') bg-green-100 text-green-800
                                @elseif($appointment->status == 'upcoming') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800 @endif">
                                @if($appointment->status == 'prescribed')
                                    <i class="fas fa-prescription-bottle-alt mr-1"></i>Prescribed
                                @elseif($appointment->status == 'completed')
                                    <i class="fas fa-check-circle mr-1"></i>Completed
                                @elseif($appointment->status == 'upcoming')
                                    <i class="fas fa-clock mr-1"></i>Upcoming
                                @else
                                    <i class="fas fa-times-circle mr-1"></i>Missed
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    @if($appointment->patient_attended && !$appointment->doctor_visited)
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <form method="POST" action="{{ route('doctor.appointments.visited', $appointment->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-check mr-2"></i>
                                Confirm Visit
                            </button>
                        </form>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Click to confirm that the patient visited and was examined
                        </p>
                    </div>
                    @elseif($appointment->status == 'completed' && !$appointment->prescription)
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <div class="flex space-x-3">
                            <a href="{{ route('doctor.prescriptions.create', $appointment->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-prescription-bottle-alt mr-2"></i>
                                Give Prescription
                            </a>
                            <a href="{{ route('doctor.medical-tests.create', $appointment->patient->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-flask mr-2"></i>
                                Medical Test
                            </a>
                        </div>
                    </div>
                    @elseif($appointment->prescription)
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <div class="flex space-x-3">
                            <span class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest">
                                <i class="fas fa-file-medical mr-2"></i>
                                Prescription Issued
                            </span>
                            <a href="{{ route('doctor.medical-tests.create', $appointment->patient->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-flask mr-2"></i>
                                Medical Test
                            </a>
                        </div>
                    </div>
                    @elseif(!$appointment->patient_attended && $appointment->status == 'upcoming')
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <p class="text-sm text-yellow-700 bg-yellow-50 p-3 rounded-md">
                            <i class="fas fa-hourglass-half mr-2"></i>
                            Waiting for patient to mark attendance
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- No Appointments -->
        <div class="text-center py-12">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No appointments scheduled</h3>
            <p class="text-gray-500 mb-6">You don't have any patient appointments yet.</p>
            <a href="{{ route('doctor.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
        @endif

        <!-- Statistics Summary -->
        @if($appointments->count() > 0)
        <div class="mt-12 grid grid-cols-1 md:grid-cols-5 gap-6">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $appointments->count() }}</div>
                <div class="text-sm text-gray-600">Total Appointments</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $appointments->where('status', 'upcoming')->count() }}</div>
                <div class="text-sm text-gray-600">Upcoming</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $appointments->where('status', 'completed')->count() }}</div>
                <div class="text-sm text-gray-600">Completed</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $appointments->where('status', 'prescribed')->count() }}</div>
                <div class="text-sm text-gray-600">Prescribed</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $appointments->where('patient_attended', true)->where('doctor_visited', false)->count() }}</div>
                <div class="text-sm text-gray-600">Pending Confirmation</div>
            </div>
        </div>
        @endif
    </div>
</body>
</html>
