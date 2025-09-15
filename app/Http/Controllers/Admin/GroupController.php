<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $groups = Group::withCount('articles')->get();
        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        return view('admin.groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name',
            'full_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/'
        ]);

        Group::create($request->only('name', 'full_name', 'description', 'color'));

        return redirect()->route('admin.groups.index')
            ->with('success', 'Groupe créé avec succès');
    }

    public function edit(Group $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name,' . $group->id,
            'full_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/'
        ]);

        $group->update($request->only('name', 'full_name', 'description', 'color'));

        return redirect()->route('admin.groups.index')
            ->with('success', 'Groupe mis à jour avec succès');
    }

    public function destroy(Group $group)
    {
        if ($group->articles()->count() > 0) {
            return redirect()->route('admin.groups.index')
                ->with('error', 'Impossible de supprimer un groupe contenant des uniformes');
        }

        $group->delete();

        return redirect()->route('admin.groups.index')
            ->with('success', 'Groupe supprimé avec succès');
    }
}