<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Appointment - HEAL&SMILE Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .form-input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; }
        .form-input:focus { box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.5); border-color: #ef4444; outline: none; }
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
                    <span class="text-white ml-4 text-sm">Create Appointment</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-gray-200">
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

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Create New Appointment</h1>
            <p class="text-gray-600 mt-2">Schedule appointments between patients and doctors</p>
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

        <!-- Create Appointment Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.appointments.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Patient Selection -->
                    <div class="form-group">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-green-500 mr-2"></i>
                            Select Patient *
                        </label>
                        <select 
                            id="patient_id" 
                            name="patient_id" 
                            class="form-input @error('patient_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">Choose a patient</option>
                            @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} (ID: {{ $patient->id }})
                            </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Doctor Selection -->
                    <div class="form-group">
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-md text-blue-500 mr-2"></i>
                            Select Doctor *
                        </label>
                        <select 
                            id="doctor_id" 
                            name="doctor_id" 
                            class="form-input @error('doctor_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">Choose a doctor</option>
                            @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                Dr. {{ $doctor->name }} (ID: {{ $doctor->id }})
                            </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appointment Date -->
                    <div class="form-group">
                        <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar text-purple-500 mr-2"></i>
                            Appointment Date *
                        </label>
                        <input 
                            type="date" 
                            id="appointment_date" 
                            name="appointment_date" 
                            class="form-input @error('appointment_date') border-red-500 @enderror" 
                            value="{{ old('appointment_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('appointment_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appointment Time -->
                    <div class="form-group">
                        <label for="appointment_time" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            Appointment Time *
                        </label>
                        <input 
                            type="time" 
                            id="appointment_time" 
                            name="appointment_time" 
                            class="form-input @error('appointment_time') border-red-500 @enderror" 
                            value="{{ old('appointment_time') }}"
                            required
                        >
                        @error('appointment_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2 form-group">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-notes-medical text-indigo-500 mr-2"></i>
                            Appointment Description
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3" 
                            class="form-input @error('description') border-red-500 @enderror"
                            placeholder="Brief description of the appointment purpose or patient concerns"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t mt-6">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-plus mr-2"></i>
                        Create Appointment
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Tips -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-lightbulb text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Quick Tips</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Appointments can only be scheduled for future dates</li>
                            <li>Both patient and doctor will be notified via their dashboards</li>
                            <li>Patients can mark appointments as "attended" from their dashboard</li>
                            <li>Doctors can confirm visits from their appointment management page</li>
                            <li>When both parties confirm, the appointment status becomes "completed"</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
