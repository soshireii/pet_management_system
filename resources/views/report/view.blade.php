<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Report View') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('report.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                    <form action="{{ route('report.view', $pet->id) }}" method="post">
                        @csrf
                        <div class="mb-4">
                            <label class="font-bold">Pet Name:</label>
                            <label>{{$pet->pet_name}}</label>
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Species:</label>
                            <label>{{$pet->species}}</label>
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Breed:</label>
                            <label>{{$pet->breed}}</label>
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Gender:</label>
                            <label>{{$pet->gender}}</label>
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Birthdate:</label>
                            <label>{{$pet->birthdate}}</label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>