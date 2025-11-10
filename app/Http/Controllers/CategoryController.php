<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::all();
    }

    public function show($id)
    {
        return Category::findOrFail($id);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) abort(401, 'Unauthenticated');
        $this->authorizeOperator($user);

        $request->validate([
            'name' => 'required|string|unique:categories,name'
        ]);

        $category = Category::create($request->only('name'));
        return response()->json($category, 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) abort(401, 'Unauthenticated');
        $this->authorizeOperator($user);

        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:categories,name,' . $id
        ]);

        $category->update($request->only('name'));
        return response()->json($category);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user) abort(401, 'Unauthenticated');
        $this->authorizeOperator($user);

        $category = Category::findOrFail($id);
        $category->delete();

        return response()->noContent();
    }

    private function authorizeOperator($user)
    {
        if (!$user->isOperator()) {
            abort(403, 'Access denied');
        }
    }
}