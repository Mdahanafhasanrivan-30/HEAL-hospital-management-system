<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Tests - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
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
                    <span class="text-white ml-4 text-sm">My Medical Tests</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('doctor.appointments') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-calendar-check mr-2"></i>Appointments
                    </a>
                    <span class="text-white">Dr. {{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Prescribed Medical Tests</h1>
            <p class="text-gray-600 mt-2">Track the progress of all medical tests you've prescribed</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <a href="{{ route('doctor.medical-tests') }}" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm 
                        {{ request('status') ? 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' : 'border-blue-500 text-blue-600' }}">
                        All Tests ({{ $tests->count() }})
                    </a>
                    <a href="{{ route('doctor.medical-tests', ['status' => 'pending']) }}" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm
                        {{ request('status') === 'pending' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Pending ({{ $tests->where('status', 'pending')->count() }})
                    </a>
                    <a href="{{ route('doctor.medical-tests', ['status' => 'confirmed']) }}" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm
                        {{ request('status') === 'confirmed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Confirmed ({{ $tests->where('status', 'confirmed')->count() }})
                    </a>
                    <a href="{{ route('doctor.medical-tests', ['status' => 'ongoing']) }}" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm
                        {{ request('status') === 'ongoing' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Ongoing ({{ $tests->where('status', 'ongoing')->count() }})
                    </a>
                    <a href="{{ route('doctor.medical-tests', ['status' => 'completed']) }}" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm
                        {{ request('status') === 'completed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Completed ({{ $tests->where('status', 'completed')->count() }})
                    </a>
                </nav>
            </div>
        </div>

        <!-- Tests List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            @if($tests->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($tests as $test)
                        <div class="p-6 hover:bg-gray-50 transition duration-150 ease-in-out">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $test->test_name }}</h3>
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
                                            @if($test->status == 'completed') bg-green-100 text-green-800
                                            @elseif($test->status == 'ongoing') bg-orange-100 text-orange-800
                                            @elseif($test->status == 'confirmed') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($test->status) }}
                                        </span>
                                    </div>
                                    <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Patient</p>
                                            <p class="font-medium text-gray-900">{{ $test->patient->name }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Prescribed on</p>
                                            <p class="font-medium text-gray-900">{{ $test->created_at->format('M d, Y') }}</p>
                                        </div>
                                        @if($test->status == 'completed' && $test->completed_at)
                                            <div>
                                                <p class="text-sm text-gray-500">Completed on</p>
                                                <p class="font-medium text-gray-900">{{ $test->completed_at->format('M d, Y') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-sm text-gray-600">{{ Str::limit($test->test_description, 100) }}</p>
                                    
                                    @if($test->report_file_path)
                                        <div class="mt-3 flex items-center text-green-600">
                                            <i class="fas fa-file-medical mr-2"></i>
                                            <span class="text-sm font-medium">Report Available</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-6 flex flex-col space-y-2">
                                    <a href="{{ route('doctor.medical-tests.show', $test->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <i class="fas fa-eye mr-2"></i>
                                        View Details
                                    </a>
                                    @if($test->report_file_path)
                                        <a href="{{ route('doctor.medical-tests.download-report', $test->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            <i class="fas fa-download mr-2"></i>
                                            Download Report
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-vial text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Medical Tests Found</h3>
                    <p class="text-gray-500">
                        @if(request('status'))
                            No tests found with status "{{ request('status') }}".
                        @else
                            You haven't prescribed any medical tests yet.
                        @endif
                    </p>
                    <a href="{{ route('doctor.appointments') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-calendar-check mr-2"></i>
                        View Appointments
                    </a>
                </div>
            @endif
        </div>

        <!-- Statistics Cards -->
        @if($tests->count() > 0)
            <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-yellow-100">
                            <i class="fas fa-hourglass-half text-yellow-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-900">{{ $tests->where('status', 'pending')->count() }}</p>
                            <p class="text-sm text-gray-600">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100">
                            <i class="fas fa-check-circle text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-900">{{ $tests->where('status', 'confirmed')->count() }}</p>
                            <p class="text-sm text-gray-600">Confirmed</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-orange-100">
                            <i class="fas fa-cog text-orange-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-900">{{ $tests->where('status', 'ongoing')->count() }}</p>
                            <p class="text-sm text-gray-600">Ongoing</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100">
                            <i class="fas fa-flag-checkered text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-900">{{ $tests->where('status', 'completed')->count() }}</p>
                            <p class="text-sm text-gray-600">Completed</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
