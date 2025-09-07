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
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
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
                    <a href="{{ route('patient.dashboard') }}" class="text-white hover:text-gray-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                    <span class="text-white">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Medical Tests</h1>
            <p class="text-gray-600 mt-2">View medical tests recommended by your doctors</p>
        </div>

        <!-- Tests List -->
        @if($tests->count() > 0)
        <div class="space-y-6">
            @foreach($tests as $test)
            <div class="bg-white rounded-lg shadow card-hover overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <!-- Test Information -->
                        <div class="flex-1">
                            <div class="flex items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-flask text-blue-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-xl font-semibold text-gray-900">{{ $test->test_name }}</h3>
                                    <p class="text-sm text-gray-600">Recommended by Dr. {{ $test->doctor->name }}</p>
                                </div>
                            </div>

                            <!-- Test Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-calendar text-blue-500 mr-2"></i>
                                    <span><strong>Prescribed:</strong> {{ $test->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-user-md text-green-500 mr-2"></i>
                                    <span><strong>Doctor:</strong> Dr. {{ $test->doctor->name }}</span>
                                </div>
                            </div>

                            <!-- Test Description -->
                            <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                <h4 class="font-medium text-gray-900 mb-2">
                                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                    Test Details & Instructions
                                </h4>
                                <p class="text-gray-700 text-sm leading-relaxed">{{ $test->test_description }}</p>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="flex-shrink-0 ml-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if($test->status == 'completed') bg-green-100 text-green-800
                                @elseif($test->status == 'ongoing') bg-orange-100 text-orange-800
                                @elseif($test->status == 'confirmed') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                @if($test->status == 'completed')
                                    <i class="fas fa-check-circle mr-1"></i>Completed
                                @elseif($test->status == 'ongoing')
                                    <i class="fas fa-spinner mr-1"></i>In Progress
                                @elseif($test->status == 'confirmed')
                                    <i class="fas fa-clock mr-1"></i>Confirmed
                                @else
                                    <i class="fas fa-hourglass-half mr-1"></i>Pending
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex space-x-3">
                            <a href="{{ route('patient.medical-tests.show', $test->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-eye mr-2"></i>
                                View Details
                            </a>
                            @if($test->report_file_path)
                                <button data-test-id="{{ $test->id }}" onclick="downloadReport(this.dataset.testId)" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="fas fa-download mr-2"></i>
                                    Download Report
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- No Tests -->
        <div class="text-center py-12">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-flask text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Medical Tests</h3>
            <p class="text-gray-500 mb-6">You don't have any medical tests prescribed yet.</p>
            <a href="{{ route('patient.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
        @endif
    </div>

    @if(session('download_test_id'))
        <div id="download-data" data-test-id="{{ session('download_test_id') }}" data-download-url="{{ route('patient.medical-tests.direct-download', ':id') }}" style="display: none;"></div>
    @endif

    <script>
        function downloadReport(testId) {
            // First make a request to the download endpoint which will set up the redirect
            fetch('{{ route("patient.medical-tests.download-report", ":id") }}'.replace(':id', testId), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                if (response.ok) {
                    // Trigger direct download
                    window.location.href = '{{ route("patient.medical-tests.direct-download", ":id") }}'.replace(':id', testId);
                    
                    // Reload page after a short delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    alert('Error downloading report. Please try again.');
                }
            }).catch(error => {
                console.error('Download error:', error);
                alert('Error downloading report. Please try again.');
            });
        }

        // Check if download trigger is set and initiate download
        window.onload = function() {
            const downloadData = document.getElementById('download-data');
            if (downloadData) {
                const testId = downloadData.dataset.testId;
                const downloadUrl = downloadData.dataset.downloadUrl;
                // Clear the session by making a call to the direct download
                window.location.href = downloadUrl.replace(':id', testId);
            }
        };
    </script>
</body>
</html>
