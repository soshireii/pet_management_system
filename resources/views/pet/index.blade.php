<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pets') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('pet.index') }}" method="get">
                        <input type="text" name="search" placeholder="Search for pet name..." class="w-full rounded-md mb-4">
                        <button type="submit" class="px-4 py-1 rounded-md bg-blue-500 text-white mb-4">Search</button>
                    </form>
                    <a href="{{ route('pet.create') }}" class="px-4 py-1.5 rounded-md bg-green-500 text-white">Add Pet</a>
                    <table class="mt-4 w-full text-center text-gray-600 text-sm">
                        <thead class="fw-bold bg-gray-200">
                            <tr>
                                <th class="px-6 py-4">Pet Name</th>
                                <th class="px-6 py-4">Species</th>
                                <th class="px-6 py-4">Breed</th>
                                <th class="px-6 py-4">Gender</th>
                                <th class="px-6 py-4">Birthdate</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pets as $pet)
                            <tr>
                                <td class="px-6 py-4">{{ $pet->pet_name }}</td>
                                <td class="px-6 py-4">{{ $pet->species }}</td>
                                <td class="px-6 py-4">{{ $pet->breed }}</td>
                                <td class="px-6 py-4">{{ $pet->gender }}</td>
                                <td class="px-6 py-4">{{ $pet->birthdate }}</td>
                                <td>
                                    <a href="{{ route('pet.edit', $pet->id) }}" class="px-4 py-1.5 rounded-md bg-green-500 text-white">Edit</a>
                                    <form action="{{ route('pet.delete', $pet->id) }}" class="inline-block" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-1 rounded-md bg-red-500 text-white" onclick="return confirm('Are you sure you want to delete this pet?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">No pets found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>