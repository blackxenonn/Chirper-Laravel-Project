<x-layout>
    <x-slot:title>Welcome</x-slot:title>

    <div class="max-w-2xl mx-auto">
        <!-- Melakukan perulangan untuk setiap data chirp[cite: 2] -->
        @foreach ($chirps as $chirp)
            <div class="card bg-base-100 shadow mt-8">
                <div class="card-body">
                    <div>
                        <div class="font-semibold text-primary">{{ $chirp['author'] }}</div>
                        <div class="mt-1">{{ $chirp['message'] }}</div>
                        <div class="text-sm text-gray-500 mt-2">{{ $chirp['time'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>