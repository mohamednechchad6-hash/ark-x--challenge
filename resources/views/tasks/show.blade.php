<x-app-layout>

    <!-- Header Slot -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Show Task') }}
        </h2>
    </x-slot>

    <!-- Content -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                <p><strong>Title:</strong> {{ $tasks->title }}</p>
                <p><strong>Description:</strong> {{ $tasks->description }}</p>

                @if ($tasks->completed)
                    <span class="btn btn-success mt-2">Completed</span>
                @else
                    <span class="btn btn-danger mt-2">Not Completed</span>
                @endif

            </div>
        </div>
    </div>

</x-app-layout>
