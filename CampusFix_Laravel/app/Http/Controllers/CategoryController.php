<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('tickets')->orderBy('name')->paginate(15);
        return view('categories.index', compact('categories'));
    }
    public function create(): View { return view('categories.create'); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100',Rule::unique('categories','name')],
            'description' => ['nullable','string','max:800'],
        ]);
        Category::create($data + ['is_active' => true]);
        return redirect()->route('categories.index')->with('success', __('ui.category_saved'));
    }
    public function edit(Category $category): View { return view('categories.edit', compact('category')); }
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100',Rule::unique('categories','name')->ignore($category->id)],
            'description' => ['nullable','string','max:800'],
        ]);
        $category->update($data);
        return redirect()->route('categories.index')->with('success', __('ui.category_saved'));
    }
    public function toggle(Category $category): RedirectResponse
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('success', __('ui.category_saved'));
    }
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->tickets()->withTrashed()->exists()) {
            $category->update(['is_active' => false]);
            return back()->with('success', __('ui.category_disabled'));
        }
        $category->delete();
        return back()->with('success', __('ui.category_removed'));
    }
}
