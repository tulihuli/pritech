<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Issue $issue)
    {
        return response()->json($issue->comments()->latest()->paginate(5));
    }

    public function store(Request $request, Issue $issue)
    {
        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'body' => 'required|string|min:3'
        ]);

        $comment = $issue->comments()->create($data);
        return response()->json($comment, 201);
    }
}