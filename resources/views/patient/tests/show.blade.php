@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('patient.tests.index') }}" class="mr-4 text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $test->test_name }}</h1>
            <p class="text-gray-600 mt-1">Test prescribed by Dr. {{ $test->doctor->name }}</p>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Test Details -->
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
                            <span class="text-sm text-gray-500">Prescribed by:</span>
                            <p class="font-medium">Dr. {{ $test->doctor->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Prescribed on:</span>
                            <p class="font-medium">{{ $test->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        @if($test->test_date)
                            <div>
                                <span class="text-sm text-gray-500">Scheduled for:</span>
                                <p class="font-medium">{{ $test->test_date->format('M d, Y') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Status</h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">Test Status:</span>
                            <p><span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $test->status_badge_color }}">
                                {{ ucfirst($test->status) }}
                            </span></p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Your Response:</span>
                            <p><span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $test->patient_confirmation_badge_color }}">
                                {{ ucfirst(str_replace('_', ' ', $test->patient_confirmation)) }}
                            </span></p>
                        </div>
                        @if($test->staff && $test->status !== 'pending')
                            <div>
                                <span class="text-sm text-gray-500">Handled by:</span>
                                <p class="font-medium">{{ $test->staff->name }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($test->test_description)
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>
                        Test Instructions
                    </h4>
                    <p class="text-blue-800">{{ $test->test_description }}</p>
                </div>
            @endif

            @if($test->patient_notes)
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>
                        Your Notes
                    </h4>
                    <p class="text-gray-800">{{ $test->patient_notes }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Patient Response Form -->
    @if($test->canBeConfirmedByPatient())
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user-check text-blue-500 mr-2"></i>
                    Respond to Test Prescription
                </h3>
                <form method="POST" action="{{ route('patient.tests.confirm', $test) }}">
                    @csrf
                    
                    <!-- Confirmation Choice -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Do you want to proceed with this test?
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="radio" name="confirmation" value="confirmed" class="mr-3" required>
                                <div>
                                    <span class="font-medium text-green-700">Yes, I want to proceed</span>
                                    <p class="text-sm text-gray-500">I agree to take this test as prescribed</p>
                                </div>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="confirmation" value="declined" class="mr-3" required>
                                <div>
                                    <span class="font-medium text-red-700">No, I decline</span>
                                    <p class="text-sm text-gray-500">I do not want to take this test</p>
                                </div>
                            </label>
                        </div>
                        @error('confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Patient Notes -->
                    <div class="mb-6">
                        <label for="patient_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Additional Notes (Optional)
                        </label>
                        <textarea 
                            id="patient_notes" 
                            name="patient_notes" 
                            rows="3" 
                            class="form-textarea w-full @error('patient_notes') border-red-500 @enderror"
                            placeholder="Any questions, concerns, or additional information you'd like to share..."
                        >{{ old('patient_notes') }}</textarea>
                        @error('patient_notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full md:w-auto inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Response
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Test Report -->
    @if($test->hasReport())
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-file-medical text-green-500 mr-2"></i>
                    Test Report
                </h3>
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-red-500 text-2xl mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-900">{{ $test->report_file_name }}</p>
                            <p class="text-sm text-gray-500">
                                Completed on {{ $test->completed_at->format('M d, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('patient.tests.download-report', $test) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-download mr-2"></i>
                        Download Report
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-center">
        <a href="{{ route('patient.tests.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Tests
        </a>
    </div>
</div>
@endsection
