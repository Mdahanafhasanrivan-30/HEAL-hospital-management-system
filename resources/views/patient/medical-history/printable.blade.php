<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History - {{ isset($patient) ? $patient->name : $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            @page { margin: 1in; }
            body { print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-break { page-break-before: always; }
        }
        .header-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .info-section { border-left: 4px solid #10b981; padding-left: 1rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body class="bg-white">
    <!-- Print Button (Hidden when printed) -->
    <div class="no-print fixed top-4 right-4 z-50">
        <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-lg">
            <i class="fas fa-print mr-2"></i>Print
        </button>
        <button onclick="window.close()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-lg ml-2">
            <i class="fas fa-times mr-2"></i>Close
        </button>
    </div>

    <!-- Header -->
    <div class="header-gradient text-white p-6 mb-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold flex items-center">
                        <i class="fas fa-heartbeat mr-3"></i>
                        HEAL&SMILE Medical Center
                    </h1>
                    <p class="text-green-100 mt-1">Complete Medical History Report</p>
                </div>
                <div class="text-right">
                    <p class="text-green-100">Generated on</p>
                    <p class="text-lg font-semibold">{{ date('M d, Y \a\t h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 pb-6">
        <!-- Patient Information -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user text-blue-600 mr-2"></i>
                Patient Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Full Name</p>
                    <p class="font-semibold text-gray-900">{{ isset($patient) ? $patient->name : $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold text-gray-900">{{ isset($patient) ? $patient->email : $user->email }}</p>
                </div>
                @if(isset($patient) ? $patient->age : $user->age)
                <div>
                    <p class="text-sm text-gray-600">Age</p>
                    <p class="font-semibold text-gray-900">{{ isset($patient) ? $patient->age : $user->age }} years</p>
                </div>
                @endif
                @if(isset($patient) ? $patient->gender : $user->gender)
                <div>
                    <p class="text-sm text-gray-600">Gender</p>
                    <p class="font-semibold text-gray-900">{{ ucfirst(isset($patient) ? $patient->gender : $user->gender) }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Medical History Content -->
        @if($medicalHistory && $medicalHistory->hasContent())
            <!-- Chief Complaint -->
            @if($medicalHistory->chief_complaint)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-clipboard-list text-blue-600 mr-2"></i>
                    Chief Complaint
                </h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->chief_complaint }}</p>
                </div>
            </div>
            @endif

            <!-- Present Illness -->
            @if($medicalHistory->present_illness)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-thermometer text-yellow-600 mr-2"></i>
                    History of Present Illness
                </h3>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->present_illness }}</p>
                </div>
            </div>
            @endif

            <!-- Past Medical History -->
            @if($medicalHistory->past_medical_history)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-history text-purple-600 mr-2"></i>
                    Past Medical History
                </h3>
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->past_medical_history }}</p>
                </div>
            </div>
            @endif

            <!-- Past Surgical History -->
            @if($medicalHistory->past_surgical_history)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-cut text-red-600 mr-2"></i>
                    Past Surgical History
                </h3>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->past_surgical_history }}</p>
                </div>
            </div>
            @endif

            <!-- Family Medical History -->
            @if($medicalHistory->family_medical_history)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-users text-indigo-600 mr-2"></i>
                    Family Medical History
                </h3>
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->family_medical_history }}</p>
                </div>
            </div>
            @endif

            <!-- Social History -->
            @if($medicalHistory->social_history)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-user-friends text-pink-600 mr-2"></i>
                    Social History
                </h3>
                <div class="bg-pink-50 border border-pink-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->social_history }}</p>
                </div>
            </div>
            @endif

            <!-- Two Column Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Allergies -->
                @if($medicalHistory->allergies)
                <div class="info-section">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                        Allergies
                    </h3>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                        <p class="text-gray-800">{{ $medicalHistory->allergies }}</p>
                    </div>
                </div>
                @endif

                <!-- Current Medications -->
                @if($medicalHistory->current_medications)
                <div class="info-section">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                        <i class="fas fa-pills text-teal-600 mr-2"></i>
                        Current Medications
                    </h3>
                    <div class="bg-teal-50 border border-teal-200 rounded-lg p-4">
                        <p class="text-gray-800">{{ $medicalHistory->current_medications }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Immunization History -->
            @if($medicalHistory->immunization_history)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-syringe text-cyan-600 mr-2"></i>
                    Immunization History
                </h3>
                <div class="bg-cyan-50 border border-cyan-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->immunization_history }}</p>
                </div>
            </div>
            @endif

            <!-- Review of Systems -->
            @if($medicalHistory->review_of_systems)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-stethoscope text-gray-600 mr-2"></i>
                    Review of Systems
                </h3>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="text-gray-800">{{ $medicalHistory->review_of_systems }}</p>
                </div>
            </div>
            @endif

            <!-- Uploaded File Information -->
            @if($medicalHistory->uploaded_file_name)
            <div class="info-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                    <i class="fas fa-file-upload text-blue-600 mr-2"></i>
                    Uploaded Medical Documents
                </h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-gray-800">
                        <i class="fas fa-file-alt mr-2"></i>
                        {{ $medicalHistory->uploaded_file_name }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">Additional medical document uploaded by patient</p>
                </div>
            </div>
            @endif

            <!-- Footer Information -->
            <div class="border-t border-gray-200 pt-6 mt-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <p><strong>Last Updated:</strong> {{ $medicalHistory->last_updated_by_patient ? $medicalHistory->last_updated_by_patient->format('M d, Y \a\t h:i A') : 'N/A' }}</p>
                        <p><strong>Document ID:</strong> MH-{{ $medicalHistory->id ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <p><strong>Report Generated By:</strong> HEAL&SMILE System</p>
                        <p><strong>Print Date:</strong> {{ date('M d, Y \a\t h:i A') }}</p>
                    </div>
                </div>
            </div>
        @else
            <!-- No Medical History -->
            <div class="text-center py-12">
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                    <i class="fas fa-file-medical text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Medical History Available</h3>
                <p class="text-gray-500">No medical history information has been recorded for this patient.</p>
            </div>
        @endif
    </div>

    <!-- Print Footer -->
    <div class="text-center text-xs text-gray-500 mt-8 pb-4 border-t border-gray-200">
        <p>This medical history report was generated by HEAL&SMILE Medical Center System</p>
        <p>For questions or concerns, please contact our medical staff</p>
    </div>
</body>
</html>
