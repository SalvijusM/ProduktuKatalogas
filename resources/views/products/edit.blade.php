@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 max-w-md">
        <h1 class="text-2xl font-bold mb-4">Redaguoti produktą</h1>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="block mb-1">Pavadinimas</label>
                <input type="text" name="title" value="{{ $product->title }}" class="border w-full p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label class="block mb-1">Aprašymas</label>
                <textarea name="description" class="border w-full p-2 rounded" rows="3" required>{{ $product->description }}</textarea>
            </div>
            <div class="mb-3">
                <label class="block mb-1">Kaina</label>
                <input type="number" name="price" step="0.01" value="{{ $product->price }}" class="border w-full p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label class="block mb-1">Pridėjimo data</label>
                <input type="date" name="date_added" value="{{ $product->date_added }}" class="border w-full p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label class="block mb-1">Kategorija</label>
                <select name="category_id" class="border w-full p-2 rounded" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Atnaujinti</button>
            <a href="{{ route('products.index') }}" class="ml-4">Atgal</a>
        </form>
    </div>
@endsection
