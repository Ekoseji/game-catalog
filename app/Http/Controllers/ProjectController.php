<?php

namespace App\Http\Controllers;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'description' => 'required|string',
            'image1' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image4' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $validated;

        // Сохраняем файлы в storage/app/public/projects
        foreach (['image1','image2','image3','image4'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $request->file($img)->store('projects', 'public');
            }
        }

        Project::create($data);

        return redirect()->route('admin.index')->with('success', 'Проект добавлен!');
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'description' => 'nullable|string',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png',
            'image3' => 'nullable|image|mimes:jpg,jpeg,png',
            'image4' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $validated;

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
