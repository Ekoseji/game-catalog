@extends('layouts.app')

@section('content')
    @auth('admin')
        <div class="w-11/12">
            <a href="{{ route('game.create') }}"
               class="bg-blue-600 text-white px-4 mx-4 py-2 rounded hover:bg-blue-700 transition">
                Новый шаблон проекта
            </a>
        </div>
    @endauth
    <div class="catalog">
        @foreach($projects as $project)
            <x-project
                :title="$project->title"
                :description="$project->description"
                :cost="$project->cost"
                :image1="$project->image1"
                :image2="$project->image2"
                :image3="$project->image3"
                :image4="$project->image4"
                :id="$project->id"
            />
        @endforeach
    </div>
@endsection

<style>
    .catalog {
        padding: 1rem;
        display: grid;
        gap: 1rem;
        grid-template-columns: auto auto auto;
    }
</style>

