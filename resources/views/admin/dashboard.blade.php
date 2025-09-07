@extends('layouts.main')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-tachometer-alt text-blue-500 mr-3"></i>
                        Admin Dashboard
                    </h1>
                    <p class="text-gray-600 mt-2">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle text-green-400 mr-2"></i>
                        System Online
                    </span>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="medical-card p-6 hover-scale">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-3xl text-blue-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</h3>
                        <p class="text-gray-600">Total Users</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>+12% from last month</span>
                    </div>
                </div>
            </div>

            <div class="medical-card p-6 hover-scale">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-md text-3xl text-purple-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $usersByType['doctor'] ?? 0 }}</h3>
                        <p class="text-gray-600">Doctors</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-blue-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>+5% from last month</span>
                    </div>
                </div>
            </div>

            <div class="medical-card p-6 hover-scale">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-injured text-3xl text-green-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $usersByType['patient'] ?? 0 }}</h3>
                        <p class="text-gray-600">Patients</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>+18% from last month</span>
                    </div>
                </div>
            </div>

            <div class="medical-card p-6 hover-scale">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-nurse text-3xl text-pink-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">{{ ($usersByType['nurse'] ?? 0) + ($usersByType['staff'] ?? 0) }}</h3>
                        <p class="text-gray-600">Staff Members</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>+8% from last month</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="medical-card p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Quick Actions
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-300">
                    <i class="fas fa-user-plus text-2xl text-blue-500 mb-2"></i>
                    <span class="text-sm font-medium text-blue-700">Add User</span>
                </a>
                <a href="{{ route('admin.users') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-300">
                    <i class="fas fa-users text-2xl text-green-500 mb-2"></i>
                    <span class="text-sm font-medium text-green-700">Manage Users</span>
                </a>
                <a href="{{ route('admin.appointment-requests') }}" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors duration-300">
                    <i class="fas fa-clipboard-list text-2xl text-yellow-500 mb-2"></i>
                    <span class="text-sm font-medium text-yellow-700">Appointment Requests</span>
                </a>
                <a href="{{ route('admin.appointments.create') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-300">
                    <i class="fas fa-calendar-plus text-2xl text-purple-500 mb-2"></i>
                    <span class="text-sm font-medium text-purple-700">Create Appointment</span>
                </a>
            </div>
        </div>

        <!-- User Distribution Chart and Recent Activity -->
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <!-- User Distribution -->
            <div class="medical-card p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-pie text-blue-500 mr-2"></i>
                    User Distribution
                </h2>
                <div class="space-y-4">
                    @foreach(['admin' => 'Admin', 'doctor' => 'Doctors', 'patient' => 'Patients', 'nurse' => 'Nurses', 'staff' => 'Staff'] as $type => $label)
                        @php
                            $count = $usersByType[$type] ?? 0;
                            $percentage = $totalUsers > 0 ? ($count / $totalUsers) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                <span class="text-sm text-gray-500">{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="medical-card p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clock text-green-500 mr-2"></i>
                    Recent Activity
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                        <i class="fas fa-user-plus text-blue-500 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">New patient registered</p>
                            <p class="text-xs text-gray-500">2 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-green-50 rounded-lg">
                        <i class="fas fa-calendar-check text-green-500 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Appointment scheduled</p>
                            <p class="text-xs text-gray-500">15 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                        <i class="fas fa-user-edit text-yellow-500 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Doctor profile updated</p>
                            <p class="text-xs text-gray-500">1 hour ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-file-medical text-purple-500 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Medical record added</p>
                            <p class="text-xs text-gray-500">3 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="medical-card p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-server text-gray-500 mr-2"></i>
                System Status
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-database text-2xl text-green-500"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Database</h3>
                    <p class="text-sm text-green-600">Operational</p>
                </div>
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-cloud text-2xl text-green-500"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Cloud Services</h3>
                    <p class="text-sm text-green-600">Online</p>
                </div>
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-shield-alt text-2xl text-yellow-500"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Security</h3>
                    <p class="text-sm text-yellow-600">Monitoring</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Add real-time updates simulation
    setInterval(() => {
        // Simulate real-time activity updates
        const activities = document.querySelectorAll('.bg-blue-50, .bg-green-50, .bg-yellow-50, .bg-purple-50');
        activities.forEach(activity => {
            activity.style.animation = 'pulse 0.5s ease-in-out';
        });
    }, 30000);

    // Add hover effects for quick actions
    document.querySelectorAll('.bg-blue-50, .bg-green-50, .bg-purple-50, .bg-orange-50').forEach(action => {
        action.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        action.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>
@endpush
@endsection
