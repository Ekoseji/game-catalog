<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        $currentRoute = request()->route()->getName();
        if ($currentRoute === 'games.index'){
            return view('index', ['projects' => $projects]);
        }
        return back();
    }

    public function create()
    {
        return view('create');
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();

        // Сохраняем файлы в storage/app/public/projects
        foreach (['image1','image2','image3','image4'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $request->file($img)->store('projects', 'public');
            }
        }

        Project::create($data);

        return redirect()->route('games.index')->with('success', 'Проект добавлен!');
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $data = $request->validated();

        foreach (['image1','image2','image3','image4'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $request->file($img)->store('projects', 'public');
            }
        }

        $project->update($data);

        return redirect()->route('games.index')->with('success', 'Проект успешно обновлён.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Ищем проект по ID
        $project = Project::findOrFail($id);

        // Возвращаем view с переданным проектом
        return view('show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('edit', compact('project'));
    }

    // Удаляем проект
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('games.index')->with('success', 'Проект успешно удалён.');
    }
}
