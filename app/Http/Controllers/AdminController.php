<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Course;
use App\Models\Teacher;

class AdminController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();
        $courses = Course::all();
        $teachers = Teacher::all();
        return view('admin.admin', compact('blogs', 'courses', 'teachers'));
    }

    // Blog
    public function storeBlog(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        $blog = Blog::create($request->all());
        return response()->json(['success' => true, 'blog' => $blog]);
    }

    public function destroyBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();
        return response()->json(['success' => true]);
    }

    // Course
    public function storeCourse(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'credits' => 'required|integer',
            'max_students' => 'required|integer',
            'description' => 'required|string',
        ]);

        $course = Course::create($request->all());
        return response()->json(['success' => true, 'course' => $course]);
    }

    public function destroyCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json(['success' => true]);
    }

    // Teacher
    public function storeTeacher(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'bio' => 'required|string',
        ]);

        $teacher = Teacher::create($request->all());
        return response()->json(['success' => true, 'teacher' => $teacher]);
    }

    public function destroyTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return response()->json(['success' => true]);
    }
}

