@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">{{ $project->title }}</h1>
        <p class="mb-4">{{ $project->description }}</p>
        <p class="text-blue-600 font-semibold mb-4">{{ $project->cost }} ₽</p>

        <div class="grid grid-cols-2 gap-4">
            @for ($i = 1; $i <= 4; $i++)
                @php $image = 'image'.$i; @endphp
                @if ($project->$image)
                    <img src="{{ asset('storage/' . $project->$image) }}" alt="Изображение {{ $i }}" class="w-full h-48 object-cover rounded">
                @endif
            @endfor
        </div>
    </div>
@endsection
