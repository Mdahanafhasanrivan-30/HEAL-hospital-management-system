<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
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
                    <span class="text-white ml-4 text-sm">Patient Dashboard</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white">Welcome, {{ Auth::user()->name }}</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Patient Dashboard</h1>
            <p class="text-gray-600 mt-2">Manage your health records and appointments</p>
        </div>

        <!-- Profile Completion Alert -->
        @if(!$patientProfile || !$patientProfile->blood_group)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Please complete your profile for better healthcare services.
                        <a href="{{ route('patient.profile.edit') }}" class="font-medium underline">Update Profile</a>
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">{{ $stats[0]['label'] }}</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats[0]['value'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-prescription-bottle-alt text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">{{ $stats[1]['label'] }}</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats[1]['value'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-file-medical text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">{{ $stats[2]['label'] }}</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats[2]['value'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-heartbeat text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">{{ $stats[3]['label'] }}</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats[3]['value'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Health Profile</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-user text-blue-500 w-5"></i>
                            <span class="ml-3 text-gray-700">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-tint text-red-500 w-5"></i>
                            <span class="ml-3 text-gray-700">Blood Group: {{ $patientProfile->blood_group ?? 'Not specified' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-birthday-cake text-purple-500 w-5"></i>
                            <span class="ml-3 text-gray-700">Age: {{ Auth::user()->age ?? 'Not specified' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-green-500 w-5"></i>
                            <span class="ml-3 text-gray-700">{{ Auth::user()->contact_no ?? 'No contact' }}</span>
                        </div>
                        @if($patientProfile && $patientProfile->emergency_contact)
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-orange-500 w-5"></i>
                            <span class="ml-3 text-gray-700">Emergency: {{ $patientProfile->emergency_contact }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-t">
                        <a href="{{ route('patient.profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <a href="{{ route('patient.appointments') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                            <i class="fas fa-calendar-check text-2xl text-green-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Check Appointments</span>
                        </a>

                        <a href="{{ route('patient.book-appointment') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors">
                            <i class="fas fa-calendar-plus text-2xl text-blue-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Book Appointment</span>
                        </a>

                        <a href="{{ route('patient.medical-history.show') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors">
                            <i class="fas fa-file-medical text-2xl text-purple-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Medical Records</span>
                        </a>

                        <a href="{{ route('patient.appointments') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                            <i class="fas fa-prescription text-2xl text-orange-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Prescriptions</span>
                        </a>

                        <a href="{{ route('patient.medical-tests.index') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-red-300 hover:bg-red-50 transition-colors">
                            <i class="fas fa-flask text-2xl text-red-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Medical Tests</span>
                        </a>

                        <button type="button" disabled title="Coming soon" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg transition-colors opacity-60 cursor-not-allowed">
                            <i class="fas fa-credit-card text-2xl text-indigo-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Billing</span>
                            <span class="text-xs text-gray-400">Coming soon</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Upcoming Appointments</h3>
                <div class="space-y-4">
                    @forelse($upcomingAppointments as $appointment)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-md text-blue-500 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ optional($appointment->doctor)->name }}@if(optional($appointment->doctorProfile)->specialization) - {{ $appointment->doctorProfile->specialization }}@endif</p>
                                <p class="text-xs text-gray-500">{{ $appointment->appointment_date->format('l, M d, Y') }}, {{ $appointment->appointment_time->format('g:i A') }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('patient.appointments') }}" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">View</a>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 bg-gray-50 rounded-lg text-sm text-gray-500">
                        No upcoming appointments. <a href="{{ route('patient.book-appointment') }}" class="text-blue-600 underline">Book one now</a>.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>
