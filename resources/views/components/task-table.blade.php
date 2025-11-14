@props(['task'])
<div>
    <tr>
        <th scope="row">{{ $task->id }}</th>
        <td>{{ $task->title }}</td>
        <td>{{ $task->description }}</td>
        @if ($task->completed)
            <td style="color: green;">Completed</td>
        @else
            <td style="color: red;">No Completed</td>
        @endif
        <td><a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary">Update</a>
            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-success">Show</a>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                    Delete
                </button>
            </form>

        </td>


    </tr>
</div>
