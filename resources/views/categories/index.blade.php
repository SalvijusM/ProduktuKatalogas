@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Kategorijos</h1>
        @auth
            <a href="{{ route('categories.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                <button type="submit" class="bg-gray-500 text-white px-3 py-2 rounded ml-2">Pridėti kategoriją</button>
            </a>
        @endauth

        <table class="w-full mt-4 border">
            <thead>
            <tr class="bg-gray-200">
                <th class="p-2 text-left">ID</th>
                <th class="p-2 text-left">Pavadinimas</th>
                <th class="p-2 text-left">Veiksmai</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($categories as $category)
                <tr class="border-t">
                    <td class="p-2">{{ $category->id }}</td>
                    <td class="p-2">{{ $category->name }}</td>
                    @auth
                        <td class="p-2">
                            <a href="{{ route('categories.edit', $category) }}" class="text-blue-500">Redaguoti</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline">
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
