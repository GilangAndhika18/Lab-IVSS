<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Member;

class PublicMemberController extends Controller
{
    public function index() 
    {
        $members = Member::with('position')
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->paginate(12);

        return view('member.index', compact('members'));
    }

    public function show(Member $member) 
    {
         if (!$member->is_active) {
            abort(404);
         }

         $member->load([
            'position',
            'publications' => function ($query) {
                $query->orderBy('publication_authors.author_order', 'asc');
            }
         ]);

         return view('member.show', compact('member'));
    }
}