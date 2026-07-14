<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $project->name }}</title>
</head>
<body>
    <h1>{{ $project->name }}</h1>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    <ul>
        @foreach ($project->tasks as $task)
            <li>{{ $task->title }}</li>
        @endforeach
    </ul>
</body>
</html>
