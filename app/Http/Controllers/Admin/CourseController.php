<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\Module;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    public function index()
    {
        return view('admin.course.index', ['courses' => Course::all()]);
    }

    public function create()
    {
        return view('admin.course.create', ['categories' => Category::where('status', 1)->get()]);
    }
    public function store(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id', // must exist in categories table
            'name' => 'required|string|max:255|unique:courses,name', // unique in courses table
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,webp|max:2048',
            'status' => 'required|in:0,1', // only 0 or 1
        ]);

        // Handle image upload
        if ($request->file('image')) {
            $image     = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/course-images/';
            $image->move($directory, $imageName);
            $imageUrl = $directory . $imageName;
        } else {
            $imageUrl = null;
        }

        // Create a new course
        $course                 = new Course();
        $course->name           = $request->name;
        $course->description    = $request->description;
        $course->category_id    = $request->category_id;
        $course->price          = $request->price;
        $course->image          = $imageUrl;
        $course->save();

        // Handle modules
        if (!empty($request->modules)) {
            foreach ($request->modules as $moduleData) {
                // Create a new module
                Module::newModule($moduleData, $course->id);
            }
        }
        return redirect('/course')->with('success', 'Course created successfully!');
    }

    public function edit($id)
    {
        Course::with(['modules.contents', 'category'])->find($id);
        return view('admin.course.edit', [
            'course'     => Course::find($id),
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255|unique:courses,name,' . $course->id,
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        // Image upload or keep old
        if ($request->file('image')) {
            $image     = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/course-images/';
            $image->move($directory, $imageName);
            $imageUrl  = $directory . $imageName;
        } else {
            $imageUrl = $course->image;
        }

        // Update course data
        $course->name         = $request->name;
        $course->description  = $request->description;
        $course->category_id  = $request->category_id;
        $course->price = $request->price;
        $course->image        = $imageUrl;
        $course->save();

        // Handle modules
        if (!empty($request->modules)) {
            foreach ($request->modules as $moduleData) {
                // Delete module if _destroy is set
                if (!empty($moduleData['_destroy']) && !empty($moduleData['id'])) {
                    Module::find($moduleData['id'])?->delete();
                    continue;
                }

                if (!empty($moduleData['id'])) {
                    Module::updateModule($moduleData, $course->id, $moduleData['id']);
                } else {
                    Module::newModule($moduleData, $course->id);
                }
            }
        }

        return redirect('/course')->with('success', 'Course updated successfully.');
    }

    public function destroy($id)
    {
        $course = Course::with('modules.contents')->find($id);

        if (!$course) {
            return back()->with('error', 'Course not found.');
        }

        // Delete all contents and modules
        foreach ($course->modules as $module) {
            foreach ($module->contents as $content) {
                $content->delete();
            }
            $module->delete();
        }

        // Delete the course itself
        $course->delete();

        return back()->with('success', 'Course deleted successfully.');
    }
}
