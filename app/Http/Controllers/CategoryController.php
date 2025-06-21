<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function create()
    {
        return view('category.create'); 
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255|unique:category,description',
        ]);
    
        try {
            Category::create($validated);
            return redirect()->route('admin.categories')->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create category: '.$e->getMessage());
        }
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|unique:category,description,' . $id . ',category_id',
        ]);
        
        // Find the category by its primary key (category_id)
        $category = Category::findOrFail($id);
    
        // Update the category description
        $category->description = $request->description;
    
        // Save the updated category
        $category->save();
    
        // Redirect to the category list with a success message
        return redirect()->route('admin.categories')->with('success', 'Category updated successfully.');
    }
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        
        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully.');
    }
    public function restore($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        
        return redirect()->route('admin.categories')->with('success', 'Category restored successfully.');
    }

}
