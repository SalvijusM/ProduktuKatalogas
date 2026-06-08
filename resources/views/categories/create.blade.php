@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 max-w-md">
        <h1 class="text-2xl font-bold mb-4">Nauja kategorija</h1>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Pavadinimas</label>
                <input type="text" name="name" class="border w-full p-2 rounded" required>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Išsaugoti</button>
            <a href="{{ route('categories.index') }}" class="ml-4">Atgal</a>
        </form>
    </div>
@endsection
