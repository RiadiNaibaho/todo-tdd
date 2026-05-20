<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Todo - TDD</title>
    <!-- Kita gunakan Tailwind CSS via CDN agar tampilannya langsung rapi dan modern -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">Daftar Tugas Hari Ini</h1>

        <!-- Form Tambah Tugas Baru -->
        <form action="/todos" method="POST" class="flex gap-2 mb-6">
            @csrf
            <input type="text" name="title" placeholder="Tulis tugas baru Anda..." required 
                class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md font-medium">
                Tambah
            </button>
        </form>

        <hr class="mb-6 border-gray-200">

        <!-- Form Filter Rentang Tanggal Selesai -->
        <form action="/todos" method="GET" class="bg-gray-50 p-4 rounded-md mb-6 flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-1.5 rounded-md text-sm font-medium">
                    Filter
                </button>
                @if(request()->has('start_date'))
                    <a href="/todos" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-1.5 rounded-md text-sm font-medium flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Daftar Tugas -->
        @if($todos->isEmpty())
            <p class="text-gray-500 text-center py-4">Belum ada tugas hari ini.</p>
        @else
            <ul class="space-y-3">
                @foreach($todos as $todo)
                    <li class="flex items-center justify-between p-3 border border-gray-200 rounded-md {{ $todo->is_completed ? 'bg-green-50 border-green-200' : 'bg-white' }}">
                        <div class="flex flex-col">
                            <!-- Judul Tugas -->
                            <span class="{{ $todo->is_completed ? 'line-through text-gray-400 font-medium' : 'text-gray-700 font-medium' }}">
                                {{ $todo->title }}
                            </span>
                            <!-- Waktu Selesai jika ada -->
                            @if($todo->is_completed && $todo->completed_at)
                                <span class="text-xs text-green-600 mt-0.5">
                                    Selesai pada: {{ \Carbon\Carbon::parse($todo->completed_at)->format('d M Y H:i') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Tombol Centang Selesai (Hanya muncul jika tugas belum selesai) -->
                            @if(!$todo->is_completed)
                                <form action="/todos/{{ $todo->id }}/complete" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Tandai Selesai" class="bg-green-500 hover:bg-green-600 text-white p-1.5 rounded-md text-sm">
                                        ✓ Selesai
                                    </button>
                                </form>
                            @endif

                            <!-- Tombol Hapus Tugas -->
                            <form action="/todos/{{ $todo->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus" class="bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-md text-sm">
                                    🗑 Hapus
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</body>
</html>
