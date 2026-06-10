@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard
</h1>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500">
            Products
        </h3>

        <p class="text-3xl font-bold">
            0
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500">
            Categories
        </h3>

        <p class="text-3xl font-bold">
            0
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500">
            Users
        </h3>

        <p class="text-3xl font-bold">
            1
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500">
            Suppliers
        </h3>

        <p class="text-3xl font-bold">
            0
        </p>
    </div>

</div>

@endsection