<x-app-layout>

<div class="max-w-6xl mx-auto mt-10">

<h2 class="text-xl font-bold mb-6">Compare Properties</h2>

<table class="w-full border">

<tr class="bg-gray-100">
<th class="border p-2">Title</th>
<th class="border p-2">Price</th>
<th class="border p-2">Area</th>
</tr>

@foreach($properties as $property)

<tr>

<td class="border p-2">{{ $property->title }}</td>
<td class="border p-2">{{ $property->price }}</td>
<td class="border p-2">{{ $property->area }}</td>

</tr>

@endforeach

</table>

</div>

</x-app-layout>