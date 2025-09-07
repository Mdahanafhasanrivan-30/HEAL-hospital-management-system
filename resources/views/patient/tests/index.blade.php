@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Prescribed Tests</h1>
        <p class="text-gray-600 mt-1">View and manage tests prescribed by your doctors</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tests List -->
    <div class="space-y-6">
        @if($tests->count() > 0)
            @foreach($tests as $test)
            <div class="bg-white rounded-lg shadow border-l-4 {{ $test->status === 'completed' ? 'border-green-500' : ($test->status === 'pending' ? 'border-yellow-500' : 'border-blue-500') }}">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $test->test_name }}</h3>
                            <div class="flex items-center space-x-4 text-sm text-gray-600">
                                <span><i class="fas fa-user-md mr-1"></i> Dr. {{ $test->doctor->name }}</span>
                                <span><i class="fas fa-calendar mr-1"></i> Prescribed: {{ $test->created_at->format('M d, Y') }}</span>
                                @if($test->test_date)
                                    <span><i class="fas fa-clock mr-1"></i> Scheduled: {{ $test->test_date->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-col items-end space-y-2">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $test->status_badge_color }}">
                                {{ ucfirst($test->status) }}
                            </span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $test->patient_confirmation_badge_color }}">
                                Your Response: {{ ucfirst(str_replace('_', ' ', $test->patient_confirmation)) }}
                            </span>
                        </div>
                    </div>

                    @if($test->test_description)
                        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Test Instructions:</h4>
                            <p class="text-gray-700">{{ $test->test_description }}</p>
                        </div>
                    @endif

                    @if($test->patient_notes)
                        <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                            <h4 class="font-medium text-blue-900 mb-2">Your Notes:</h4>
                            <p class="text-blue-800">{{ $test->patient_notes }}</p>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3 pt-4 border-t">
                        @if($test->canBeConfirmedByPatient())
                            <a href="{{ route('patient.tests.show', $test) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-check mr-2"></i>
                                Respond to Test
                            </a>
                        @endif

                        <a href="{{ route('patient.tests.show', $test) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="fas fa-eye mr-2"></i>
                            View Details
                        </a>

                        @if($test->hasReport())
                            <a href="{{ route('patient.tests.download-report', $test) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-download mr-2"></i>
                                Download Report
                            </a>
                        @endif
                    </div>

                    <!-- Progress Timeline -->
                    <div class="mt-4 pt-4 border-t">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex flex-col items-center {{ $test->status !== 'pending' ? 'text-green-600' : 'text-gray-400' }}">
                                <div class="w-8 h-8 rounded-full {{ $test->status !== 'pending' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center mb-1">
                                    <i class="fas fa-prescription-bottle"></i>
                                </div>
                                <span>Prescribed</span>
                            </div>
                            <div class="flex-1 h-px {{ $test->patient_confirmation === 'confirmed' ? 'bg-green-300' : 'bg-gray-300' }} mx-2"></div>
                            <div class="flex flex-col items-center {{ $test->patient_confirmation === 'confirmed' ? 'text-green-600' : 'text-gray-400' }}">
                                <div class="w-8 h-8 rounded-full {{ $test->patient_confirmation === 'confirmed' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center mb-1">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <span>Confirmed</span>
                            </div>
                            <div class="flex-1 h-px {{ $test->status === 'ongoing' || $test->status === 'completed' ? 'bg-green-300' : 'bg-gray-300' }} mx-2"></div>
                            <div class="flex flex-col items-center {{ $test->status === 'ongoing' || $test->status === 'completed' ? 'text-green-600' : 'text-gray-400' }}">
                                <div class="w-8 h-8 rounded-full {{ $test->status === 'ongoing' || $test->status === 'completed' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center mb-1">
                                    <i class="fas fa-flask"></i>
                                </div>
                                <span>In Progress</span>
                            </div>
                            <div class="flex-1 h-px {{ $test->status === 'completed' ? 'bg-green-300' : 'bg-gray-300' }} mx-2"></div>
                            <div class="flex flex-col items-center {{ $test->status === 'completed' ? 'text-green-600' : 'text-gray-400' }}">
                                <div class="w-8 h-8 rounded-full {{ $test->status === 'completed' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center mb-1">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <span>Completed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-6">
                {{ $tests->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <i class="fas fa-flask text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Tests Prescribed</h3>
                <p class="text-gray-500">You don't have any prescribed tests at the moment.</p>
            </div>
        @endif
    </div>
</div>
@endsection
