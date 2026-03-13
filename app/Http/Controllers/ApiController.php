<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;

class ApiController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function getStates(Request $request)
    {
        $search = $request->input('search');
        $states = State::query()
            ->when($search, function($query, $search) {
                $query->where('state_title', 'like', "%{$search}%");
            })
            ->paginate(10); // Adjust the number of results per page as needed
    
        return response()->json([
            'data' => $states->items(),
            'next_page_url' => $states->nextPageUrl(),
        ]);
    }
}
