<?php

namespace App\Http\Controllers\Ingeniring;

use App\Http\Controllers\Controller;
use App\Models\Generator;
use App\Models\House;
use Illuminate\Http\Request;

class GeneratorController extends Controller
{
    public function index()
    {
        return view('ingeniring.pump-house.generator.index', [
            'items' => Generator::query()->orderByDesc(Generator::getPrimaryKey())->paginate(25)
        ]);
    }
    public function edit($id)
    {
        return view('ingeniring.pump-house.generator.edit', ['item' => Generator::query()->find($id)]);
    }
    public function create()
    {
        return view('ingeniring.pump-house.generator.create', ['houses' => House::all()]);
    }
    public function store(Request $request)
    {
        $item = new Generator;
        $item->house_id = $request->input(Generator::getHouseIdColumn());
        $item->start = $request->input(Generator::getStartColumn());
        $item->description = $request->input(Generator::getDescriptionColumn());

        if($request->input(Generator::getEndColumn())) {
            $item->end = $request->input(Generator::getEndColumn());
            $item->working_time = $item->start->diffInMinutes($item->end);
        }

        $item->save();
        return redirect()->route('ingeniring.pump-house.generator.index');
    }
    public function update(Request $request)
    {
        $item = Generator::query()->find($request->input(Generator::getPrimaryKey()));

        $end = $request->input(Generator::getEndColumn());
        if(! $end) throw new \Exception(__('Заповніть час виключення'));

        $item->end = $end;
        $item->start = $request->input(Generator::getStartColumn());

        $item->working_time = round($item->start->diffInMinutes($item->end));
        $item->description = $request->input(Generator::getDescriptionColumn());

        $item->save();
        return redirect()->route('ingeniring.pump-house.generator.index');
    }
}
