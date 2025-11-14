<x-app-layout>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Update Task') }}
                    </h2>
                </x-slot>

                <x-alert status="success" />


                <x-alert status="success" />

                <form action="{{ route('tasks.update', $tasks->id) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="{{ old('title', $tasks->title ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control" id="description" name="description"
                            value="{{ old('description', $tasks->description ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="completed" class="form-label">Completed</label>
                        <select class="form-select" id="completed" name="completed">
                            <option value="0"
                                {{ old('completed', $tasks->completed ?? 0) == 0 ? 'selected' : '' }}>False
                            </option>
                            <option value="1"
                                {{ old('completed', $tasks->completed ?? 0) == 1 ? 'selected' : '' }}>True
                            </option>
                        </select>
                    </div>


                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>


</x-app-layout>
