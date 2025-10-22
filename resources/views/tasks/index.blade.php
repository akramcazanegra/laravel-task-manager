<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        ul { list-style: none; padding: 0; }
        li { padding: 10px; border: 1px solid #ccc; margin-bottom: 5px; cursor: grab; }
    </style>
</head>
<body>
    <h1>Task Manager</h1>

    <!-- Create Task Form -->
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Task Name" required>
        <button type="submit">Add Task</button>
    </form>

    <!-- Task List -->
    <ul id="task-list">
        @foreach($tasks as $task)
            <li data-id="{{ $task->id }}">
                {{ $task->name }}
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>

    <!-- JS for drag & drop -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <script>
        const el = document.getElementById('task-list');
        const sortable = Sortable.create(el, {
            animation: 150,
            onEnd: function () {
                let taskIds = [];
                document.querySelectorAll('#task-list li').forEach(li => {
                    taskIds.push(li.dataset.id);
                });

                fetch('{{ route('tasks.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ task_ids: taskIds })
                });
            }
        });
    </script>
</body>
</html>
