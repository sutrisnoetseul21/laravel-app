<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionCategoryController extends Controller
{
    public function index()
    {
        $categories = QuestionCategory::orderBy('name')->get();
        return view('admin.question-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:question_categories']);
        QuestionCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);
        return redirect()->route('admin.question-categories.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function edit(QuestionCategory $questionCategory)
    {
        return view('admin.question-categories.edit', ['category' => $questionCategory]);
    }

    public function update(Request $request, QuestionCategory $questionCategory)
    {
        $request->validate(['name' => 'required|string|max:255|unique:question_categories,name,' . $questionCategory->id]);
        $questionCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);
        return redirect()->route('admin.question-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(QuestionCategory $questionCategory)
    {
        $questionCategory->delete();
        return redirect()->route('admin.question-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}