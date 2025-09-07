<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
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
                    <span class="text-white ml-4 text-sm">Doctor Dashboard</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white">Welcome, Dr. {{ Auth::user()->name }}</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Doctor Dashboard</h1>
            <p class="text-gray-600 mt-2">Manage your medical practice and patient care</p>
        </div>

        <!-- Profile Completion Alert -->
        @if(!$doctorProfile || !$doctorProfile->specialization)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Please complete your profile to provide better patient care.
                        <a href="{{ route('doctor.profile.edit') }}" class="font-medium underline">Update Profile</a>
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
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Patients</p>
                        <p class="text-2xl font-semibold text-gray-900">24</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Today's Appointments</p>
                        <p class="text-2xl font-semibold text-gray-900">8</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-stethoscope text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Consultations</p>
                        <p class="text-2xl font-semibold text-gray-900">156</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-star text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Rating</p>
                        <p class="text-2xl font-semibold text-gray-900">4.8</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Profile Summary</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-user-md text-blue-500 w-5"></i>
                            <span class="ml-3 text-gray-700">Dr. {{ Auth::user()->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-medical-kit text-green-500 w-5"></i>
                            <span class="ml-3 text-gray-700">{{ $doctorProfile->specialization ?? 'Not specified' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-graduation-cap text-purple-500 w-5"></i>
                            <span class="ml-3 text-gray-700">{{ $doctorProfile->qualifications ?? 'Not specified' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-orange-500 w-5"></i>
                            <span class="ml-3 text-gray-700">{{ $doctorProfile->years_of_experience ?? 0 }} years experience</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t">
                        <a href="{{ route('doctor.profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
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
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('doctor.appointments') }}" class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                            <i class="fas fa-calendar-check text-2xl text-green-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Patient Appointments</span>
                        </a>

                        <a href="{{ route('doctor.medical-tests') }}" class="flex flex-col items-center p-4 border border-teal-200 rounded-lg hover:border-teal-300 hover:bg-teal-50 transition-colors">
                            <i class="fas fa-vial text-2xl text-teal-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Medical Tests</span>
                        </a>

                        <a href="{{ route('doctor.appointments') }}" class="flex flex-col items-center p-4 border border-blue-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors">
                            <i class="fas fa-prescription text-2xl text-blue-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Issue Prescription</span>
                        </a>

                        <button class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors">
                            <i class="fas fa-clipboard-list text-2xl text-purple-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Patient Records</span>
                        </button>

                        <button class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                            <i class="fas fa-prescription-bottle-alt text-2xl text-orange-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Prescriptions</span>
                        </button>

                        <button class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-red-300 hover:bg-red-50 transition-colors">
                            <i class="fas fa-chart-line text-2xl text-red-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Reports</span>
                        </button>

                        <button class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                            <i class="fas fa-cog text-2xl text-indigo-600 mb-2"></i>
                            <span class="text-sm font-medium text-gray-700">Settings</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                <div class="space-y-4">
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-plus text-green-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-900">New patient registration: John Doe</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-calendar-check text-blue-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-900">Appointment completed: Jane Smith</p>
                            <p class="text-xs text-gray-500">4 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <i class="fas fa-prescription text-purple-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-900">Prescription updated for Patient #123</p>
                            <p class="text-xs text-gray-500">6 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
