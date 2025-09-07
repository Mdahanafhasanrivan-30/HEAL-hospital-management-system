@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('doctor.tests.index') }}" class="mr-4 text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Prescribe New Test</h1>
            <p class="text-gray-600 mt-1">Create a new test prescription for your patient</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow">
        <form method="POST" action="{{ route('doctor.tests.store') }}" class="p-6">
            @csrf

            <!-- Patient Selection -->
            <div class="mb-6">
                <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user text-blue-500 mr-2"></i>
                    Select Patient
                </label>
                <select 
                    id="patient_id" 
                    name="patient_id" 
                    class="form-select w-full @error('patient_id') border-red-500 @enderror"
                    {{ $appointment ? 'readonly' : '' }}
                >
                    @if($appointment)
                        <option value="{{ $appointment->patient->id }}" selected>{{ $appointment->patient->name }} - {{ $appointment->patient->email }}</option>
                    @else
                        <option value="">Choose a patient...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} - {{ $patient->email }}
                            </option>
                        @endforeach
                    @endif
                </select>
                @error('patient_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hidden Appointment ID -->
            @if($appointment)
                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
            @endif

            <!-- Test Name -->
            <div class="mb-6">
                <label for="test_name" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-flask text-green-500 mr-2"></i>
                    Test Name *
                </label>
                <input 
                    type="text" 
                    id="test_name" 
                    name="test_name" 
                    value="{{ old('test_name') }}"
                    class="form-input w-full @error('test_name') border-red-500 @enderror"
                    placeholder="e.g., Blood Test, X-Ray, MRI Scan, ECG"
                    required
                >
                @error('test_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Enter the specific name of the test to be performed</p>
            </div>

            <!-- Test Description -->
            <div class="mb-6">
                <label for="test_description" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-clipboard-list text-purple-500 mr-2"></i>
                    Test Description / Instructions
                </label>
                <textarea 
                    id="test_description" 
                    name="test_description" 
                    rows="4" 
                    class="form-textarea w-full @error('test_description') border-red-500 @enderror"
                    placeholder="Provide detailed instructions for the test, any specific preparations needed, or additional notes for the patient and staff..."
                >{{ old('test_description') }}</textarea>
                @error('test_description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Include any special instructions, preparations, or clinical indications</p>
            </div>

            <!-- Test Date -->
            <div class="mb-6">
                <label for="test_date" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar text-orange-500 mr-2"></i>
                    Preferred Test Date (Optional)
                </label>
                <input 
                    type="date" 
                    id="test_date" 
                    name="test_date" 
                    value="{{ old('test_date') }}"
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    class="form-input w-full @error('test_date') border-red-500 @enderror"
                >
                @error('test_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Leave blank if no specific date is required</p>
            </div>

            <!-- Information Box -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Test Prescription Process</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Patient will be notified about the prescribed test</li>
                                <li>Patient can confirm or decline the test</li>
                                <li>Once confirmed, staff will manage the test process</li>
                                <li>Test reports will be available to both doctor and patient</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-between pt-6 border-t">
                <a href="{{ route('doctor.tests.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i>
                    Prescribe Test
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill test date to tomorrow if not set
    const testDateInput = document.getElementById('test_date');
    if (!testDateInput.value) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        testDateInput.value = tomorrow.toISOString().split('T')[0];
    }
});
</script>
@endsection
