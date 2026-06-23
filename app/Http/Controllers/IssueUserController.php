<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\Http\Request;

class IssueUserController extends Controller
{
    public function sync(Request $request, Issue $issue)
    {
        $request->validate(['users' => 'nullable|array', 'users.*' => 'exists:users,id']);
        $issue->assignees()->sync($request->users ?? []);
        return response()->json(['assignees' => $issue->assignees()->get()]);
    }
}