<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index', ['categories' => Category::all()]);
    }

    public function create()
    {
        return view('admin.category.create');
    }
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|unique:categories,name',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $category                 = new Category();
        $category->name           = $request->name;
        $category->slug           = Str::slug($request->name);
        $category->description    = $request->description;
        $category->status         = $request->status;
        $category->save();

        return back()->with('success', 'Category Create Successfully');
    }

    public function edit($id)
    {
        return view('admin.category.edit', ['category' => Category::find($id)]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id,
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $category->name           = $request->name;
        $category->slug           = Str::slug($request->name);
        $category->description    = $request->description;
        $category->status         = $request->status;
        $category->save();

        return redirect('/category')->with('success', 'Category info update successfully.');
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        $category->delete();
        return back()->with('success', 'Category info delete successfully.');
    }
}
