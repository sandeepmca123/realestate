<x-app-layout>

<div class="max-w-6xl mx-auto mt-10">

<form action="{{ route('properties.search') }}" method="GET" class="mb-6">

<input type="text" name="min_price" placeholder="Min Price" class="border p-2">

<input type="text" name="max_price" placeholder="Max Price" class="border p-2">

<button class="bg-blue-500 text-white px-4 py-2 rounded">
Search
</button>

</form>

<div class="grid grid-cols-3 gap-4">

@foreach($properties as $property)

<div class="border p-4 rounded">

<h3 class="font-bold">{{ $property->title }}</h3>

<p>{{ $property->price }}</p>

<form action="{{ route('favorite.store',$property->id) }}" method="POST">

@csrf

<button class="text-red-500">
❤️ Save
</button>

</form>

</div>

@endforeach

</div>

</div>

</x-app-layout>