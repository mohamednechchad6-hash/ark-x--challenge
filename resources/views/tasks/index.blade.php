<x-app-layout>
    <!-- Content -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Show Task') }}
                    </h2>
                </x-slot>

                <table class="table table-hover">
                    <p>Filtering by : <a href="{{ route('tasks.index', ['status' => 'all']) }}"
                            class="btn btn-secondary">All</a>
                        <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
                            class="btn btn-success">Completed</a>
                        <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
                            class="btn btn-warning">Pending</a>
                    </p>
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Completed</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <x-task-table :task="$task" />
                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</x-app-layout>
