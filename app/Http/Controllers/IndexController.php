<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $courses = Course::latest()->take(4)->get();
        //$tags = Tag::get();

        $tags = Tag::withCount('courses')
        ->with(['courses' => fn ($query) => $query->withCount('lessons')])
        ->get();


        return view('pages.index', compact('courses', 'tags'));
    }
}
