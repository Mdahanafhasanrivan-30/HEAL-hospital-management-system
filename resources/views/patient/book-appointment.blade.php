<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .form-input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; }
        .form-input:focus { box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.5); border-color: #10b981; outline: none; }
        .doctor-card { transition: all 0.3s ease; }
        .doctor-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .doctor-card.selected { border-color: #10b981; background-color: #f0fdf4; }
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
                    <span class="text-white ml-4 text-sm">Book Appointment</span>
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

    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Book an Appointment</h1>
            <p class="text-gray-600 mt-2">Select your preferred doctor and schedule your visit</p>
            
            <!-- Medical History Button -->
            <div class="mt-4">
                <a href="{{ route('patient.medical-history.show') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-file-medical mr-2"></i>
                    Manage Medical History
                </a>
                <p class="text-sm text-gray-500 mt-1">Update your medical history to help doctors provide better care</p>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('patient.appointment-request') }}" id="bookingForm">
                @csrf

                <!-- Doctor Selection -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user-md text-green-500 mr-2"></i>
                        Select a Doctor *
                    </h3>
                    <input type="hidden" name="doctor_id" id="selectedDoctorId" required>
                    
                    @if($doctors->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($doctors as $doctor)
                        <div class="doctor-card border border-gray-200 rounded-lg p-4 cursor-pointer" 
                             data-doctor-id="{{ $doctor->id }}">
                            <div class="flex items-center mb-3">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-md text-blue-600 text-xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h4 class="font-semibold text-gray-900">Dr. {{ $doctor->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $doctor->doctorProfile->specialization ?? 'General Practice' }}</p>
                                </div>
                            </div>
                            
                            @if($doctor->doctorProfile)
                            <div class="space-y-2 text-sm text-gray-600">
                                @if($doctor->doctorProfile->experience_years)
                                <div class="flex items-center">
                                    <i class="fas fa-calendar text-orange-500 mr-2"></i>
                                    <span>{{ $doctor->doctorProfile->experience_years }} years experience</span>
                                </div>
                                @endif
                                
                                @if($doctor->doctorProfile->qualifications)
                                <div class="flex items-center">
                                    <i class="fas fa-graduation-cap text-purple-500 mr-2"></i>
                                    <span>{{ Str::limit($doctor->doctorProfile->qualifications, 30) }}</span>
                                </div>
                                @endif
                                
                                @if($doctor->doctorProfile->department)
                                <div class="flex items-center">
                                    <i class="fas fa-building text-blue-500 mr-2"></i>
                                    <span>{{ $doctor->doctorProfile->department }}</span>
                                </div>
                                @endif
                            </div>
                            @endif
                            
                            <div class="mt-3 text-center">
                                <span class="text-xs text-green-600 font-medium">Click to select</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <i class="fas fa-user-md text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500">No doctors are currently available.</p>
                    </div>
                    @endif
                    
                    @error('doctor_id')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Appointment Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Preferred Date -->
                    <div>
                        <label for="preferred_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar text-blue-500 mr-2"></i>
                            Preferred Date *
                        </label>
                        <input 
                            type="date" 
                            id="preferred_date" 
                            name="preferred_date" 
                            class="form-input @error('preferred_date') border-red-500 @enderror" 
                            value="{{ old('preferred_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('preferred_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preferred Time -->
                    <div>
                        <label for="preferred_time" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            Preferred Time *
                        </label>
                        <select 
                            id="preferred_time" 
                            name="preferred_time" 
                            class="form-input @error('preferred_time') border-red-500 @enderror"
                            required
                        >
                            <option value="">Select time</option>
                            <option value="09:00" {{ old('preferred_time') == '09:00' ? 'selected' : '' }}>9:00 AM</option>
                            <option value="09:30" {{ old('preferred_time') == '09:30' ? 'selected' : '' }}>9:30 AM</option>
                            <option value="10:00" {{ old('preferred_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                            <option value="10:30" {{ old('preferred_time') == '10:30' ? 'selected' : '' }}>10:30 AM</option>
                            <option value="11:00" {{ old('preferred_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                            <option value="11:30" {{ old('preferred_time') == '11:30' ? 'selected' : '' }}>11:30 AM</option>
                            <option value="14:00" {{ old('preferred_time') == '14:00' ? 'selected' : '' }}>2:00 PM</option>
                            <option value="14:30" {{ old('preferred_time') == '14:30' ? 'selected' : '' }}>2:30 PM</option>
                            <option value="15:00" {{ old('preferred_time') == '15:00' ? 'selected' : '' }}>3:00 PM</option>
                            <option value="15:30" {{ old('preferred_time') == '15:30' ? 'selected' : '' }}>3:30 PM</option>
                            <option value="16:00" {{ old('preferred_time') == '16:00' ? 'selected' : '' }}>4:00 PM</option>
                            <option value="16:30" {{ old('preferred_time') == '16:30' ? 'selected' : '' }}>4:30 PM</option>
                        </select>
                        @error('preferred_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Reason for Visit -->
                <div class="mb-6">
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-notes-medical text-purple-500 mr-2"></i>
                        Reason for Visit *
                    </label>
                    <textarea 
                        id="reason" 
                        name="reason" 
                        rows="4" 
                        class="form-input @error('reason') border-red-500 @enderror"
                        placeholder="Please describe your symptoms or reason for the appointment"
                        required
                    >{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('patient.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Request
                    </button>
                </div>
            </form>
        </div>

        <!-- Information Note -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Appointment Process</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Your appointment request will be sent to our admin team for approval</li>
                            <li>You will receive confirmation within 24 hours</li>
                            <li>Check your appointments page for status updates</li>
                            <li>We are here for your healthcare needs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add event listeners for doctor selection
        document.addEventListener('DOMContentLoaded', function() {
            // Add click listeners to all doctor cards
            document.querySelectorAll('.doctor-card').forEach(card => {
                card.addEventListener('click', function() {
                    const doctorId = this.getAttribute('data-doctor-id');
                    selectDoctor(doctorId, this);
                });
            });

            // Restore selection if there's an old value
            const oldDoctorId = '{{ old("doctor_id") }}';
            if (oldDoctorId) {
                const oldDoctorCard = document.querySelector(`[data-doctor-id="${oldDoctorId}"]`);
                if (oldDoctorCard) {
                    selectDoctor(oldDoctorId, oldDoctorCard);
                }
            }
        });

        function selectDoctor(doctorId, element) {
            // Remove selection from all doctor cards
            document.querySelectorAll('.doctor-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection to clicked card
            element.classList.add('selected');
            
            // Set the hidden input value
            document.getElementById('selectedDoctorId').value = doctorId;
        }
    </script>
</body>
</html>
