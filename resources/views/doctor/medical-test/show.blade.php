<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Test Details - HEAL&SMILE</title>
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
                    <span class="text-white ml-4 text-sm">Medical Test Details</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('doctor.appointments') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Appointments
                    </a>
                    <span class="text-white">Dr. {{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $test->test_name }}</h1>
            <p class="text-gray-600 mt-2">Test for {{ $test->patient->name }}</p>
        </div>

        <!-- Test Details Card -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Test Information</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-500">Test Name:</span>
                                <p class="font-medium">{{ $test->test_name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Patient:</span>
                                <p class="font-medium">{{ $test->patient->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Date Prescribed:</span>
                                <p class="font-medium">{{ $test->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                            @if($test->completed_at)
                                <div>
                                    <span class="text-sm text-gray-500">Completed on:</span>
                                    <p class="font-medium">{{ $test->completed_at->format('M d, Y h:i A') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Status</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-500">Current Status:</span>
                                <p><span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
                                    @if($test->status == 'completed') bg-green-100 text-green-800
                                    @elseif($test->status == 'ongoing') bg-orange-100 text-orange-800
                                    @elseif($test->status == 'confirmed') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($test->status) }}
                                </span></p>
                            </div>
                            @if($test->staff)
                                <div>
                                    <span class="text-sm text-gray-500">Handled by:</span>
                                    <p class="font-medium">{{ $test->staff->name }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Test Description -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>
                        Test Description & Instructions
                    </h4>
                    <p class="text-blue-800 leading-relaxed">{{ $test->test_description }}</p>
                </div>

                <!-- Test Report Section -->
                @if($test->report_file_path)
                    <div class="mb-6 p-4 bg-green-50 rounded-lg">
                        <h4 class="font-semibold text-green-900 mb-3">
                            <i class="fas fa-file-medical mr-2"></i>
                            Test Report
                        </h4>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-800 font-medium">{{ $test->report_file_name }}</p>
                                <p class="text-green-700 text-sm">
                                    Uploaded on {{ $test->updated_at->format('M d, Y h:i A') }}
                                </p>
                            </div>
                            <a href="{{ route('doctor.medical-tests.download-report', $test->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-download mr-2"></i>
                                Download Report
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mb-6 p-4 bg-yellow-50 rounded-lg">
                        <h4 class="font-semibold text-yellow-900 mb-2">
                            <i class="fas fa-clock mr-2"></i>
                            Test Report Status
                        </h4>
                        <p class="text-yellow-800">
                            @if($test->status == 'completed')
                                Test completed. Waiting for staff to upload the report.
                            @else
                                Test report will be available once the test is completed and processed.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-center space-x-4">
            <a href="{{ route('doctor.appointments') }}" class="inline-flex items-center px-6 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Appointments
            </a>
        </div>
    </div>
</body>
</html>
