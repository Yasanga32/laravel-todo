<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium ToDo - Laravel CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 mb-2">
                My Tasks
            </h1>
            <p class="text-gray-500 font-medium">Simple. Elegant. Productive.</p>
        </div>

        <!-- Add Todo Form -->
        <div class="glass rounded-3xl p-6 shadow-xl mb-8">
            <form action="{{ route('todos.store') }}" method="POST" class="flex gap-4">
                @csrf
                <input type="text" name="title" placeholder="What needs to be done?" 
                    class="flex-1 bg-white/50 border-0 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-400 outline-none transition-all placeholder:text-gray-400 font-medium"
                    required autofocus>
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-4 rounded-2xl transition-all hover:scale-105 active:scale-95 shadow-lg shadow-indigo-200">
                    Add Task
                </button>
            </form>
            @error('title')
                <p class="text-red-500 text-sm mt-2 ml-4">{{ $message }}</p>
            @enderror
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-700 px-6 py-4 rounded-2xl mb-8 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Todo List -->
        <div class="space-y-4">
            @forelse($todos as $todo)
                <div class="glass rounded-2xl p-5 shadow-sm flex items-center justify-between group hover:shadow-md transition-all">
                    <div class="flex items-center gap-4 flex-1">
                        <form action="{{ route('todos.update', $todo) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_completed" value="{{ $todo->is_completed ? 0 : 1 }}">
                            <button type="submit" class="w-7 h-7 rounded-full border-2 {{ $todo->is_completed ? 'bg-green-500 border-green-500' : 'border-indigo-300' }} flex items-center justify-center transition-all">
                                @if($todo->is_completed)
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @endif
                            </button>
                        </form>
                        
                        <div class="flex-1">
                            @if($todo->is_completed)
                                <span class="text-gray-400 line-through font-medium text-lg decoration-2">{{ $todo->title }}</span>
                            @else
                                <span class="text-gray-700 font-semibold text-lg">{{ $todo->title }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 p-2 rounded-xl hover:bg-red-50 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-indigo-50 mb-4">
                        <svg class="w-10 h-10 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No tasks found. Start by adding one above!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
