<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\House;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    public function index(Request $request)
    {
        $query = House::query();
        if($request->has('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        return view('houses.index', [
            'items' => $query->paginate(12),
            'groups' => Group::all()
        ]);
    }
    public function hosts($id)
    {
        return view('houses.hosts', ['items' => House::getById($id)->hosts]);
    }
}
