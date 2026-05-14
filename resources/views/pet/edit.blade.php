<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Pet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('pet.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                    <form action="{{ route('pet.update', $pet->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="font-bold">Pet Name:</label>
                            <input type="text" name="pet_name" class="w-full rounded-md" required value="{{ $pet->pet_name }}">
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Species:</label>
                            <input type="text" name="species" class="w-full rounded-md" required value="{{ $pet->species }}">
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Breed:</label>
                            <input type="text" name="breed" class="w-full rounded-md" required value="{{ $pet->breed }}">
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Gender:</label>
                            <select name="gender" class="w-full rounded-md">
                                <option value="male" {{$pet->status == 'male' ? 'selected' : ''}} >Male</option>
                                <option value="female" {{$pet->status == 'female' ? 'selected' : ''}} >Female</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="font-bold">Birthdate:</label>
                            <input type="date" name="birthdate" class="w-full rounded-md" required value="{{ $pet->birthdate }}">
                        </div>
                        <button class="px-4 py-1 rounded-md bg-green-500 text-white">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>