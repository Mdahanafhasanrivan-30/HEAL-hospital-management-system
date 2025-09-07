<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Test - HEAL&SMILE</title>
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
                    <span class="text-white ml-4 text-sm">Medical Test Checkup</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Medical Test Checkup</h1>
            <p class="text-gray-600 mt-2">Prescribe necessary medical tests for {{ $patient->name }}</p>
        </div>

        <!-- Patient Info Card -->
        <div class="bg-white rounded-lg shadow mb-6 p-6">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-user text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">{{ $patient->name }}</h3>
                    <p class="text-gray-600">Patient ID: {{ $patient->id }}</p>
                    <p class="text-gray-600">Email: {{ $patient->email }}</p>
                </div>
            </div>
        </div>

        <!-- Test Form -->
        <div class="bg-white rounded-lg shadow">
            <form method="POST" action="{{ route('doctor.medical-tests.store') }}" class="p-6">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                <!-- Test Name -->
                <div class="mb-6">
                    <label for="test_name" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-flask text-blue-500 mr-2"></i>
                        Test Name *
                    </label>
                    <input 
                        type="text" 
                        id="test_name" 
                        name="test_name" 
                        value="{{ old('test_name') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('test_name') border-red-500 @enderror"
                        placeholder="e.g., Blood Test, X-Ray, MRI, ECG, Urine Test"
                        required
                    >
                    @error('test_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Enter the specific name of the medical test</p>
                </div>

                <!-- Test Description -->
                <div class="mb-6">
                    <label for="test_description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-clipboard-list text-green-500 mr-2"></i>
                        Test Description & Instructions *
                    </label>
                    <textarea 
                        id="test_description" 
                        name="test_description" 
                        rows="8" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('test_description') border-red-500 @enderror"
                        placeholder="Provide detailed description of the test, reasons for recommending it, any preparation needed, and what the test will help diagnose..."
                        required
                    >{{ old('test_description') }}</textarea>
                    @error('test_description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Include clinical reasons, preparation instructions, and what the test will evaluate</p>
                </div>

                <!-- Information Box -->
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Medical Test Process</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Patient will be notified about the recommended test</li>
                                    <li>Test details will be visible in patient's profile</li>
                                    <li>Staff members can view all allocated tests</li>
                                    <li>Both doctor and patient can access test information anytime</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('doctor.appointments') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-plus mr-2"></i>
                        Assign Medical Test
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
