<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Tests Management - HEAL&SMILE</title>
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
                    <span class="text-white ml-4 text-sm">Medical Tests Management</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('staff.dashboard') }}" class="text-white hover:text-gray-200">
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
            <h1 class="text-3xl font-bold text-gray-900">Medical Tests Management</h1>
            <p class="text-gray-600 mt-2">View and manage all allocated medical tests</p>
        </div>

        <!-- Tests List -->
        @if($tests->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Prescribed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($tests as $test)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $test->patient->name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $test->patient->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $test->test_name }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($test->test_description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Dr. {{ $test->doctor->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($test->status == 'completed') bg-green-100 text-green-800
                                    @elseif($test->status == 'ongoing') bg-orange-100 text-orange-800
                                    @elseif($test->status == 'confirmed') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($test->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $test->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    @if($test->status == 'pending')
                                        <form method="POST" action="{{ route('staff.medical-tests.confirm', $test->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-900" onclick="return confirm('Are you sure you want to confirm this test as completed?')">
                                                <i class="fas fa-check"></i> Confirm Complete
                                            </button>
                                        </form>
                                    @elseif($test->status == 'completed')
                                        @if(!$test->report_file_path)
                                            <button onclick="showUploadModal(this)" 
                                                    class="text-blue-600 hover:text-blue-900"
                                                    data-test-id="{{ $test->id }}"
                                                    data-test-name="{{ $test->test_name }}"
                                                    data-patient-name="{{ $test->patient->name }}">
                                                <i class="fas fa-upload"></i> Upload Report
                                            </button>
                                        @else
                                            <span class="text-gray-500">
                                                <i class="fas fa-file-pdf"></i> Report Uploaded
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">No action needed</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistics Summary -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $tests->count() }}</div>
                <div class="text-sm text-gray-600">Total Tests</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $tests->where('status', 'pending')->count() }}</div>
                <div class="text-sm text-gray-600">Pending</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $tests->where('status', 'ongoing')->count() }}</div>
                <div class="text-sm text-gray-600">Ongoing</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $tests->where('status', 'completed')->count() }}</div>
                <div class="text-sm text-gray-600">Completed</div>
            </div>
        </div>
        @else
        <!-- No Tests -->
        <div class="text-center py-12">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-flask text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Medical Tests</h3>
            <p class="text-gray-500 mb-6">No medical tests have been allocated yet.</p>
            <a href="{{ route('staff.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
        @endif
    </div>

    <!-- File Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Upload Test Report</h3>
                    <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="uploadForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Test:</label>
                        <p id="uploadTestName" class="text-gray-900 font-semibold"></p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient:</label>
                        <p id="uploadPatientName" class="text-gray-900"></p>
                    </div>
                    
                    <div>
                        <label for="report_file" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                            Test Report (PDF only) *
                        </label>
                        <input 
                            type="file" 
                            id="report_file" 
                            name="report_file" 
                            accept=".pdf"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required
                        >
                        <p class="text-xs text-gray-500 mt-1">Maximum file size: 10MB</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeUploadModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-upload mr-2"></i>
                            Upload Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Message Modal -->
    @if(session('success'))
    <div id="successModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                    <i class="fas fa-check text-green-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-2">Success!</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">{{ session('success') }}</p>
                </div>
                <div class="items-center px-4 py-3">
                    <button onclick="closeSuccessModal()" class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        function showUploadModal(button) {
            const testId = button.getAttribute('data-test-id');
            const testName = button.getAttribute('data-test-name');
            const patientName = button.getAttribute('data-patient-name');
            
            document.getElementById('uploadTestName').textContent = testName;
            document.getElementById('uploadPatientName').textContent = patientName;
            document.getElementById('uploadForm').action = '/staff/medical-tests/' + testId + '/upload-report';
            document.getElementById('uploadModal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
            document.getElementById('uploadForm').reset();
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Close modals when clicking outside
        document.getElementById('uploadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUploadModal();
            }
        });
    </script>

    @if(session('success'))
    <script>
        // Auto close success modal after 3 seconds
        setTimeout(function() {
            closeSuccessModal();
        }, 3000);
    </script>
    @endif
</body>
</html>
