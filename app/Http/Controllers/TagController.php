<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Issue;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index() { return view('tags.index', ['tags' => Tag::all()]); }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|unique:tags,name|max:50', 'color' => 'nullable|string|max:7']);
        Tag::create($data);
        return redirect()->route('tags.index')->with('success', 'New global tracking taxonomy created.');
    }

    public function sync(Request $request, Issue $issue)
    {
        $request->validate(['tags' => 'nullable|array', 'tags.*' => 'exists:tags,id']);
        $issue->tags()->sync($request->tags ?? []);
        return response()->json(['tags' => $issue->tags()->get()]);
    }
}