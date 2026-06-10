@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-2xl font-bold">
        Categories
    </h1>

    <a href="{{ route('categories.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">

        Add Category

    </a>

</div>

@endsection