<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;

class GroupController extends Controller
{
    /**
     * Liste des groupes avec leurs uniformes
     */
    public function index()
    {
        $groups = Group::withCount('articles')->get();

        return response()->json([
            'success' => true,
            'data' => $groups
        ]);
    }

    /**
     * Uniformes d'un groupe spécifique
     */
    public function uniforms(Group $group)
    {
        $uniforms = $group->articles()
            ->where('is_available', true)
            ->with('category')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => [
                'group' => $group,
                'uniforms' => $uniforms->items(),
                'meta' => [
                    'current_page' => $uniforms->currentPage(),
                    'last_page' => $uniforms->lastPage(),
                    'per_page' => $uniforms->perPage(),
                    'total' => $uniforms->total()
                ]
            ]
        ]);
    }
}

