<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Requests - HEAL&SMILE Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .modal { display: none; position: fixed; z-index: 50; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
        .modal-content { background-color: #fefefe; margin: 15% auto; padding: 20px; border-radius: 8px; width: 90%; max-width: 500px; }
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
                    <span class="text-white ml-4 text-sm">Appointment Requests</span>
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

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Appointment Requests</h1>
            <p class="text-gray-600 mt-2">Review and manage patient appointment requests</p>
        </div>

        <!-- Success/Error Messages -->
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

        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    @foreach($errors->all() as $error)
                        <p class="text-sm text-red-700">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $pendingRequests->count() }}</div>
                <div class="text-sm text-gray-600">Pending Requests</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $approvedRequests->count() }}</div>
                <div class="text-sm text-gray-600">Recent Approvals</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $pendingRequests->count() + $approvedRequests->count() }}</div>
                <div class="text-sm text-gray-600">Total Today</div>
            </div>
        </div>

        <!-- Pending Requests -->
        @if($pendingRequests->count() > 0)
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-hourglass-half text-yellow-500 mr-2"></i>
                Pending Approval ({{ $pendingRequests->count() }})
            </h2>
            <div class="space-y-6">
                @foreach($pendingRequests as $request)
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- Patient Info -->
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-green-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $request->patient->name }}</h3>
                                    <p class="text-sm text-gray-600">Patient ID: {{ $request->patient->id }}</p>
                                </div>
                            </div>

                            <!-- Patient Details -->
                            @if($request->patient->patientProfile)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div class="text-sm text-gray-700">
                                    <i class="fas fa-birthday-cake text-orange-500 mr-2"></i>
                                    <strong>Age:</strong> 
                                    @if($request->patient->birth_date)
                                        {{ $request->patient->birth_date->age }} years
                                    @elseif($request->patient->age)
                                        {{ $request->patient->age }} years
                                    @else
                                        N/A
                                    @endif
                                </div>
                                <div class="text-sm text-gray-700">
                                    <i class="fas fa-tint text-red-500 mr-2"></i>
                                    <strong>Blood:</strong> {{ $request->patient->patientProfile->blood_group ?? 'N/A' }}
                                </div>
                                <div class="text-sm text-gray-700">
                                    <i class="fas fa-phone text-green-500 mr-2"></i>
                                    <strong>Phone:</strong> {{ $request->patient->contact_no ?? 'N/A' }}
                                </div>
                            </div>
                            @endif

                            <!-- Doctor & Appointment Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="text-sm text-gray-700">
                                    <i class="fas fa-user-md text-blue-500 mr-2"></i>
                                    <strong>Doctor:</strong> Dr. {{ $request->doctor->name }}
                                    @if($request->doctorProfile)
                                        <br><span class="text-xs text-gray-500 ml-6">{{ $request->doctorProfile->specialization ?? 'General Practice' }}</span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-700">
                                    <i class="fas fa-calendar text-purple-500 mr-2"></i>
                                    <strong>Date:</strong> {{ $request->preferred_date->format('M d, Y') }}
                                    <br><span class="text-xs text-gray-500 ml-6">{{ $request->preferred_time->format('h:i A') }}</span>
                                </div>
                            </div>

                            <!-- Reason -->
                            <div class="mb-4">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-notes-medical text-indigo-500 mr-2"></i>
                                    <strong>Reason:</strong> {{ $request->reason }}
                                </p>
                            </div>

                            <!-- Request Info -->
                            <div class="text-xs text-gray-500 mb-4">
                                <i class="fas fa-clock mr-1"></i>
                                Requested {{ $request->created_at->diffForHumans() }}
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="flex-shrink-0 ml-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-hourglass-half mr-1"></i>Pending
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-gray-200 pt-4 mt-4 flex items-center justify-between">
                        <div class="flex space-x-3">
                            <button data-request-id="{{ $request->id }}" class="approve-btn inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-check mr-2"></i>
                                Approve
                            </button>
                            <button data-request-id="{{ $request->id }}" class="reject-btn inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-times mr-2"></i>
                                Reject
                            </button>
                        </div>
                        <div class="text-xs text-gray-500">
                            Request #{{ $request->id }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="text-center py-8 mb-8">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-inbox text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No pending requests</h3>
            <p class="text-gray-500">All appointment requests have been processed.</p>
        </div>
        @endif

        <!-- Recent Approvals -->
        @if($approvedRequests->count() > 0)
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                Recent Approvals
            </h2>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Last 10 Approved Requests</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($approvedRequests as $request)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $request->patient->name }} → Dr. {{ $request->doctor->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $request->preferred_date->format('M d, Y') }} at {{ $request->preferred_time->format('h:i A') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Approved {{ $request->approved_at->diffForHumans() }}</p>
                                @if($request->approvedBy)
                                <p class="text-xs text-gray-400">by {{ $request->approvedBy->name }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Approve Modal -->
    <div id="approveModal" class="modal">
        <div class="modal-content">
            <h4 class="text-lg font-semibold mb-4">Approve Appointment Request</h4>
            <form id="approveForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="approve_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Admin Notes (Optional)
                    </label>
                    <textarea id="approve_notes" name="admin_notes" rows="3" class="w-full p-3 border border-gray-300 rounded-md" placeholder="Add any notes about this approval"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('approveModal')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Approve</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h4 class="text-lg font-semibold mb-4">Reject Appointment Request</h4>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="reject_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Reason for Rejection *
                    </label>
                    <textarea id="reject_notes" name="admin_notes" rows="3" class="w-full p-3 border border-gray-300 rounded-md" placeholder="Please provide a reason for rejecting this appointment" required></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('rejectModal')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Reject</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add event listeners for approve and reject buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Approve buttons
            document.querySelectorAll('.approve-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const requestId = this.getAttribute('data-request-id');
                    approveRequest(requestId);
                });
            });

            // Reject buttons
            document.querySelectorAll('.reject-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const requestId = this.getAttribute('data-request-id');
                    rejectRequest(requestId);
                });
            });
        });

        function approveRequest(requestId) {
            document.getElementById('approveForm').action = `/admin/appointment-requests/${requestId}/approve`;
            document.getElementById('approveModal').style.display = 'block';
        }

        function rejectRequest(requestId) {
            document.getElementById('rejectForm').action = `/admin/appointment-requests/${requestId}/reject`;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const approveModal = document.getElementById('approveModal');
            const rejectModal = document.getElementById('rejectModal');
            if (event.target == approveModal) {
                approveModal.style.display = 'none';
            }
            if (event.target == rejectModal) {
                rejectModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
