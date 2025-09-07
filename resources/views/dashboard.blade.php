<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - HEAL&SMILE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medical-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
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
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white">Welcome, {{ Auth::user()->name }}</span>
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
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome to HEAL&SMILE Hospital Management System</p>
        </div>

        <!-- User Type Detection and Redirect -->
        @if(Auth::user()->isAdmin())
            <script>
                window.location.href = "{{ route('admin.dashboard') }}";
            </script>
        @elseif(Auth::user()->isDoctor())
            <script>
                window.location.href = "{{ route('doctor.dashboard') }}";
            </script>
        @elseif(Auth::user()->isPatient())
            <script>
                window.location.href = "{{ route('patient.dashboard') }}";
            </script>
        @elseif(Auth::user()->isNurse())
            <script>
                window.location.href = "{{ route('nurse.dashboard') }}";
            </script>
        @elseif(Auth::user()->isStaff())
            <script>
                window.location.href = "{{ route('staff.dashboard') }}";
            </script>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <i class="fas fa-exclamation-triangle text-6xl text-yellow-500 mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Unknown User Type</h2>
                <p class="text-gray-600 mb-6">Please contact administrator to set up your account properly.</p>
                <div class="space-y-4">
                    <p class="text-sm text-gray-500">You are logged in as: <strong>{{ Auth::user()->name }}</strong></p>
                    <p class="text-sm text-gray-500">User Type: <strong>{{ Auth::user()->user_type ?? 'Not Set' }}</strong></p>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
