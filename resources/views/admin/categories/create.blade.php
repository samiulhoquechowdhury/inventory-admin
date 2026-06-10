@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    Create Category
</h1>

<form method="POST"
      action="{{ route('categories.store') }}">

    @csrf

    <div class="mb-4">

        <label>Name</label>

        <input
            type="text"
            name="name"
            class="border p-2 w-full">

    </div>

    <div class="mb-4">

        <label>Description</label>

        <textarea
            name="description"
            class="border p-2 w-full">
        </textarea>

    </div>

    <button
        type="submit"
        class="bg-green-600 text-white px-4 py-2 rounded">

        Save Category

    </button>

</form>

@endsection