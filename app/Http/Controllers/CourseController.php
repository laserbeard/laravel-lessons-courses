<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::latest()
            ->withSum('lessons as length', 'length')
            ->search($request->search)
            ->tagged($request->tags)
            ->paginate(10)
            ->withQueryString();
        $tags = Tag::get();
        return view('pages.courses.index', compact('courses', 'tags'));
    }

    public function show(string $id): View
    {
        $course = Course::find($id);

        return view('pages.courses.show', compact('course'));
    }
}
