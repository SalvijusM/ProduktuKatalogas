@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        @auth<h1 class="text-2xl font-bold mb-4">Produktai</h1>@endauth
        @auth
            <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                <button type="submit" class="bg-gray-500 text-white px-3 py-2 rounded ml-2">Pridėti produktą</button>
            </a>
        @endauth

        {{-- Filtras pagal kategoriją --}}
        <form method="GET" action="{{ route('products.index') }}" class="mt-4">
            <label class="mr-2">Filtruoti pagal kategoriją:</label>
            <select name="category_id" class="border p-2 rounded">
                <option value="">-- Visos --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-gray-500 text-white px-3 py-2 rounded ml-2">Filtruoti</button>
        </form>

        <table class="w-full mt-4 border">
            <thead>
            <tr class="bg-gray-200">
                <th class="p-2 text-left">Pavadinimas</th>
                <th class="p-2 text-left">Aprašymas</th>
                <th class="p-2 text-left">Kaina</th>
                <th class="p-2 text-left">Pridėjimo data</th>
                <th class="p-2 text-left">Kategorija</th>
                @auth<th class="p-2 text-left">Veiksmai</th>@endauth
            </tr>
            </thead>
            <tbody>
            @foreach ($products as $product)
                <tr class="border-t">
                    <td class="p-2">{{ $product->title }}</td>
                    <td class="p-2">{{ $product->description }}</td>
                    <td class="p-2">{{ $product->price }} €</td>
                    <td class="p-2">{{ $product->date_added }}</td>
                    <td class="p-2">{{ $product->category->name }}</td>
                    @auth
                        <td class="p-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-500">Redaguoti</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 ml-2">Ištrinti</button>
                            </form>
                        </td>
                    @endauth
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
