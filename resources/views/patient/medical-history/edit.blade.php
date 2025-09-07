<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medical History - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .form-input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; }
        .form-input:focus { box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.5); border-color: #10b981; outline: none; }
        .form-textarea { min-height: 100px; resize: vertical; }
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
                    <span class="text-white ml-4 text-sm">Edit Medical History</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('patient.medical-history.show') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Medical History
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
            <h1 class="text-3xl font-bold text-gray-900">
                {{ $medicalHistory->exists ? 'Update' : 'Add' }} Medical History
            </h1>
            <p class="text-gray-600 mt-2">Provide detailed medical information to help doctors give you better care</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow">
            <form method="POST" action="{{ route('patient.medical-history.store') }}" enctype="multipart/form-data" class="p-6">
                @csrf

                <!-- Chief Complaint -->
                <div class="mb-6">
                    <label for="chief_complaint" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-clipboard-list text-blue-500 mr-2"></i>
                        Chief Complaint
                    </label>
                    <textarea 
                        id="chief_complaint" 
                        name="chief_complaint" 
                        rows="3" 
                        class="form-input form-textarea @error('chief_complaint') border-red-500 @enderror"
                        placeholder="What is the main reason for seeking medical care? (e.g., chest pain, headache, fever)"
                    >{{ old('chief_complaint', $medicalHistory->chief_complaint) }}</textarea>
                    @error('chief_complaint')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Describe your primary symptoms or concerns</p>
                </div>

                <!-- Present Illness -->
                <div class="mb-6">
                    <label for="present_illness" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-thermometer text-yellow-500 mr-2"></i>
                        History of Present Illness
                    </label>
                    <textarea 
                        id="present_illness" 
                        name="present_illness" 
                        rows="4" 
                        class="form-input form-textarea @error('present_illness') border-red-500 @enderror"
                        placeholder="When did symptoms start? How have they changed? What makes them better or worse?"
                    >{{ old('present_illness', $medicalHistory->present_illness) }}</textarea>
                    @error('present_illness')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Detailed description of your current illness or condition</p>
                </div>

                <!-- Past Medical History -->
                <div class="mb-6">
                    <label for="past_medical_history" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-history text-purple-500 mr-2"></i>
                        Past Medical History
                    </label>
                    <textarea 
                        id="past_medical_history" 
                        name="past_medical_history" 
                        rows="4" 
                        class="form-input form-textarea @error('past_medical_history') border-red-500 @enderror"
                        placeholder="Previous illnesses, chronic conditions, hospitalizations (e.g., diabetes, hypertension, asthma)"
                    >{{ old('past_medical_history', $medicalHistory->past_medical_history) }}</textarea>
                    @error('past_medical_history')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Any previous medical conditions, diagnoses, or chronic illnesses</p>
                </div>

                <!-- Past Surgical History -->
                <div class="mb-6">
                    <label for="past_surgical_history" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-cut text-red-500 mr-2"></i>
                        Past Surgical History
                    </label>
                    <textarea 
                        id="past_surgical_history" 
                        name="past_surgical_history" 
                        rows="3" 
                        class="form-input form-textarea @error('past_surgical_history') border-red-500 @enderror"
                        placeholder="Previous surgeries, procedures, operations with dates (e.g., appendectomy 2020, knee surgery 2018)"
                    >{{ old('past_surgical_history', $medicalHistory->past_surgical_history) }}</textarea>
                    @error('past_surgical_history')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">List all surgeries and procedures you've had</p>
                </div>

                <!-- Family Medical History -->
                <div class="mb-6">
                    <label for="family_medical_history" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-users text-indigo-500 mr-2"></i>
                        Family Medical History
                    </label>
                    <textarea 
                        id="family_medical_history" 
                        name="family_medical_history" 
                        rows="4" 
                        class="form-input form-textarea @error('family_medical_history') border-red-500 @enderror"
                        placeholder="Medical conditions in your family (parents, siblings, grandparents) - cancer, heart disease, diabetes, etc."
                    >{{ old('family_medical_history', $medicalHistory->family_medical_history) }}</textarea>
                    @error('family_medical_history')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Health conditions that run in your family</p>
                </div>

                <!-- Social History -->
                <div class="mb-6">
                    <label for="social_history" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user-friends text-pink-500 mr-2"></i>
                        Social History
                    </label>
                    <textarea 
                        id="social_history" 
                        name="social_history" 
                        rows="3" 
                        class="form-input form-textarea @error('social_history') border-red-500 @enderror"
                        placeholder="Smoking, alcohol use, exercise habits, occupation, lifestyle factors"
                    >{{ old('social_history', $medicalHistory->social_history) }}</textarea>
                    @error('social_history')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Lifestyle factors that may affect your health</p>
                </div>

                <!-- Two Column Layout for Smaller Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Allergies -->
                    <div>
                        <label for="allergies" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                            Allergies
                        </label>
                        <textarea 
                            id="allergies" 
                            name="allergies" 
                            rows="3" 
                            class="form-input form-textarea @error('allergies') border-red-500 @enderror"
                            placeholder="Drug allergies, food allergies, environmental allergies"
                        >{{ old('allergies', $medicalHistory->allergies) }}</textarea>
                        @error('allergies')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Any known allergies or adverse reactions</p>
                    </div>

                    <!-- Current Medications -->
                    <div>
                        <label for="current_medications" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-pills text-teal-500 mr-2"></i>
                            Current Medications
                        </label>
                        <textarea 
                            id="current_medications" 
                            name="current_medications" 
                            rows="3" 
                            class="form-input form-textarea @error('current_medications') border-red-500 @enderror"
                            placeholder="List all medications, supplements, vitamins with dosages"
                        >{{ old('current_medications', $medicalHistory->current_medications) }}</textarea>
                        @error('current_medications')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Include prescription and over-the-counter medications</p>
                    </div>
                </div>

                <!-- Immunization History -->
                <div class="mb-6">
                    <label for="immunization_history" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-syringe text-cyan-500 mr-2"></i>
                        Immunization History
                    </label>
                    <textarea 
                        id="immunization_history" 
                        name="immunization_history" 
                        rows="3" 
                        class="form-input form-textarea @error('immunization_history') border-red-500 @enderror"
                        placeholder="COVID-19, flu shots, childhood vaccines, travel vaccines, etc."
                    >{{ old('immunization_history', $medicalHistory->immunization_history) }}</textarea>
                    @error('immunization_history')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Recent vaccinations and immunizations</p>
                </div>

                <!-- Review of Systems -->
                <div class="mb-6">
                    <label for="review_of_systems" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-stethoscope text-gray-500 mr-2"></i>
                        Review of Systems
                    </label>
                    <textarea 
                        id="review_of_systems" 
                        name="review_of_systems" 
                        rows="4" 
                        class="form-input form-textarea @error('review_of_systems') border-red-500 @enderror"
                        placeholder="Any other symptoms or concerns not mentioned above (fatigue, weight changes, sleep issues, etc.)"
                    >{{ old('review_of_systems', $medicalHistory->review_of_systems) }}</textarea>
                    @error('review_of_systems')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Additional symptoms or health concerns</p>
                </div>

                <!-- File Upload -->
                <div class="mb-6">
                    <label for="medical_file" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-file-upload text-blue-500 mr-2"></i>
                        Upload Medical Documents (Optional)
                    </label>
                    <input 
                        type="file" 
                        id="medical_file" 
                        name="medical_file" 
                        class="form-input @error('medical_file') border-red-500 @enderror"
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    >
                    @error('medical_file')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Upload previous medical reports, lab results, or medical documents (PDF, DOC, DOCX, JPG, PNG - Max 10MB)</p>
                    
                    @if($medicalHistory->uploaded_file_name)
                    <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded">
                        <p class="text-sm text-blue-700">
                            <i class="fas fa-file-alt mr-1"></i>
                            Current file: {{ $medicalHistory->uploaded_file_name }}
                        </p>
                        <p class="text-xs text-blue-600">Upload a new file to replace the current one</p>
                    </div>
                    @endif
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('patient.medical-history.show') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-save mr-2"></i>
                        {{ $medicalHistory->exists ? 'Update' : 'Save' }} Medical History
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Information -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Tips for Completing Your Medical History</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Be as detailed and honest as possible</li>
                            <li>Include dates when you remember them</li>
                            <li>Don't worry if you can't remember everything - you can update it later</li>
                            <li>Ask family members about family medical history if needed</li>
                            <li>Include both prescription and over-the-counter medications</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
