<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('report.pdf') }}" method="get">
                        <button class="w-full rounded-md bg-yellow-700 text-white mb-4 py-2">Export to PDF</button>
                    </form>
                    <div class="grid grid-cols-3 gap-4 text-center fw-bold text-gray-600">
                        <div class="bg-white shadow rounded-md p-4">
                            <p>Total Pets</p>
                            <p>{{ $pets->count() }}</p>
                        </div>
                        <div class="bg-white shadow rounded-md p-4">
                            <p>Total Male</p>
                            <p>{{ $pets->where('gender', 'male')->count() }}</p>
                        </div>
                        <div class="bg-white shadow rounded-md p-4">
                            <p>Total Female</p>
                            <p>{{ $pets->where('gender', 'female')->count() }}</p>
                        </div>
                    </div>
                    <hr class="mt-4">
                    <table class="mt-4 w-full text-center text-gray-600 text-sm">
                        <thead class="fw-bold bg-gray-200">
                            <tr>
                                <th class="px-6 py-4">Pet Name</th>
                                <th class="px-6 py-4">Species</th>
                                <th class="px-6 py-4">Breed</th>
                                <th class="px-6 py-4">Gender</th>
                                <th class="px-6 py-4">Birthdate</th>
                                <th class="px-6 py-4">Action</th>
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
                                    <a href="{{ route('report.view', $pet->id) }}" class="px-4 py-1.5 rounded-md bg-blue-500 text-white">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td>No pets found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>