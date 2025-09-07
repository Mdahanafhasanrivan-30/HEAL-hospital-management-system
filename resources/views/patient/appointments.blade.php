<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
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
                    <span class="text-white ml-4 text-sm">My Appointments</span>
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

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Appointments</h1>
            <p class="text-gray-600 mt-2">View and manage your scheduled medical appointments</p>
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

        <!-- Pending Requests -->
        @if($pendingRequests->count() > 0)
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-hourglass-half text-yellow-500 mr-2"></i>
                Pending Appointment Requests
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pendingRequests as $request)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg shadow card-hover overflow-hidden">
                    <div class="px-6 py-4 border-b border-yellow-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $request->preferred_date->format('M d, Y') }}
                                </span>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-hourglass-half mr-1"></i>Pending
                            </span>
                        </div>
                    </div>

                    <div class="px-6 py-4">
                        <div class="mb-3">
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                <i class="fas fa-user-md text-blue-500 mr-2"></i>
                                Dr. {{ $request->doctor->name }}
                            </h3>
                            @if($request->doctorProfile)
                            <p class="text-sm text-gray-600">
                                {{ $request->doctorProfile->specialization ?? 'General Practice' }}
                            </p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <p class="text-sm text-gray-700">
                                <i class="fas fa-clock text-orange-500 mr-2"></i>
                                <strong>Time:</strong> {{ $request->preferred_time->format('h:i A') }}
                            </p>
                        </div>

                        @if($request->reason)
                        <div class="mb-3">
                            <p class="text-sm text-gray-700">
                                <i class="fas fa-notes-medical text-purple-500 mr-2"></i>
                                <strong>Reason:</strong> {{ Str::limit($request->reason, 60) }}
                            </p>
                        </div>
                        @endif

                        <div class="text-xs text-gray-500">
                            <i class="fas fa-calendar-plus mr-1"></i>
                            Requested {{ $request->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Appointments Grid -->
        @if($appointments->count() > 0)
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-calendar-check text-green-500 mr-2"></i>
                Confirmed Appointments
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($appointments as $appointment)
            <div class="bg-white rounded-lg shadow card-hover overflow-hidden">
                <!-- Status Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt text-{{ $appointment->status_color }}-500 mr-2"></i>
                            <span class="text-sm font-medium text-gray-900">
                                {{ $appointment->appointment_date->format('M d, Y') }}
                            </span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($appointment->status == 'completed') bg-green-100 text-green-800
                            @elseif($appointment->status == 'upcoming') bg-blue-100 text-blue-800
                            @elseif($appointment->status == 'prescribed') bg-purple-100 text-purple-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($appointment->status == 'completed')
                                <i class="fas fa-check-circle mr-1"></i>Completed
                            @elseif($appointment->status == 'upcoming')
                                <i class="fas fa-clock mr-1"></i>Upcoming
                            @elseif($appointment->status == 'prescribed')
                                <i class="fas fa-file-medical mr-1"></i>Prescribed
                            @else
                                <i class="fas fa-times-circle mr-1"></i>Missed
                            @endif
                        </span>
                    </div>
                </div>

                <!-- Appointment Details -->
                <div class="px-6 py-4">
                    <!-- Doctor Information -->
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <i class="fas fa-user-md text-blue-500 mr-2"></i>
                            Dr. {{ $appointment->doctor->name }}
                        </h3>
                        @if($appointment->doctorProfile)
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-stethoscope text-gray-400 mr-2"></i>
                            {{ $appointment->doctorProfile->specialization ?? 'General Practice' }}
                        </p>
                        @endif
                    </div>

                    <!-- Time -->
                    <div class="mb-4">
                        <p class="text-sm text-gray-700">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            <strong>Time:</strong> {{ $appointment->appointment_time->format('h:i A') }}
                        </p>
                    </div>

                    <!-- Description -->
                    @if($appointment->description)
                    <div class="mb-4">
                        <p class="text-sm text-gray-700">
                            <i class="fas fa-notes-medical text-purple-500 mr-2"></i>
                            <strong>Purpose:</strong> {{ $appointment->description }}
                        </p>
                    </div>
                    @endif

                    <!-- Attendance Status -->
                    <div class="mb-4 space-y-2">
                        <div class="flex items-center text-sm">
                            @if($appointment->patient_attended)
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span class="text-green-700">You marked as attended</span>
                            @else
                                <i class="fas fa-circle text-gray-300 mr-2"></i>
                                <span class="text-gray-500">Not marked as attended</span>
                            @endif
                        </div>
                        <div class="flex items-center text-sm">
                            @if($appointment->doctor_visited)
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span class="text-green-700">Doctor confirmed visit</span>
                            @else
                                <i class="fas fa-circle text-gray-300 mr-2"></i>
                                <span class="text-gray-500">Doctor visit not confirmed</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                @if($appointment->status == 'upcoming' && !$appointment->patient_attended)
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <form method="POST" action="{{ route('patient.appointments.attended', $appointment->id) }}" class="inline">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="fas fa-check mr-2"></i>
                            Mark as Attended
                        </button>
                    </form>
                </div>
                @elseif($appointment->patient_attended && !$appointment->doctor_visited)
                <div class="px-6 py-4 bg-yellow-50 border-t border-yellow-200">
                    <p class="text-center text-sm text-yellow-700">
                        <i class="fas fa-hourglass-half mr-2"></i>
                        Waiting for doctor confirmation
                    </p>
                </div>
                @elseif($appointment->prescription)
                <div class="px-6 py-4 bg-purple-50 border-t border-purple-200">
                    <a href="{{ route('patient.prescriptions.show', $appointment->id) }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-file-medical mr-2"></i>
                        View Prescription
                    </a>
                </div>
                @endif
            </div>
            @endforeach
            </div>
        </div>
        @endif

        <!-- No Content States -->
        @if($appointments->count() == 0 && $pendingRequests->count() == 0)
        <!-- No Appointments -->
        <div class="text-center py-12">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No appointments found</h3>
            <p class="text-gray-500 mb-2">Please make an appointment.</p>
            <p class="text-green-600 font-medium mb-6">We are here for your health care</p>
            <a href="{{ route('patient.book-appointment') }}" class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-calendar-plus mr-2"></i>
                Book Appointment
            </a>
        </div>
        @elseif($appointments->count() == 0 && $pendingRequests->count() > 0)
        <!-- Only Pending Requests -->
        <div class="text-center py-8">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-yellow-100 mb-4">
                <i class="fas fa-hourglass-half text-yellow-500 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Appointment Pending</h3>
            <p class="text-gray-600 mb-2">Your appointment request is being reviewed by our admin team.</p>
            <p class="text-yellow-600 font-medium">We will confirm your appointment soon!</p>
        </div>
        @endif

        <!-- Statistics Summary -->
        @if($appointments->count() > 0 || $pendingRequests->count() > 0)
        <div class="mt-12 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $appointments->count() + $pendingRequests->count() }}</div>
                <div class="text-sm text-gray-600">Total Requests</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $pendingRequests->count() }}</div>
                <div class="text-sm text-gray-600">Pending</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $appointments->where('status', 'upcoming')->count() }}</div>
                <div class="text-sm text-gray-600">Upcoming</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $appointments->where('status', 'completed')->count() }}</div>
                <div class="text-sm text-gray-600">Completed</div>
            </div>
        </div>
        @endif
    </div>
</body>
</html>
