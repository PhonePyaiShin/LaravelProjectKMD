<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ninja;
use App\Models\Dojo;

class NinjaController extends Controller
{
    public function index() {
        // Fetch all records ordered by ID descending
        $ninjas = Ninja::with('dojo')->orderBy('created_at', 'desc')->paginate(10);

        return view('ninjas.index', ['ninjas' => $ninjas]);
    }

    public function show(Ninja $ninja) {
        // route --> /ninjas/{id}
        $ninja->load('dojo');
        return view('ninjas.show', ['ninja' => $ninja]);
    }

    public function create() {
        $dojos = Dojo::all();
        return view('ninjas.create',["dojos"=> $dojos]);
    }

    public function store(Request $request) {
        // Handle POST request
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'skill'=>'required|integer|min:0| max:100',
            'bio'=>'required|string|min:20|max:1000',
            'dojo_id'=>'required|exists:dojos,id',
            ]);

            Ninja::create($validated);
            return redirect()->route('ninjas.index')->with('success','Ninja Created');
    }

    public function destroy(Ninja $ninja) {
        // Handle DELETE request
        $ninja->delete();

      return redirect()->route('ninjas.index')->with('success','Ninja Deleted');
    }


    public function edit(Ninja $ninja) {
        $dojos = Dojo::all();
        return view('ninjas.edit', compact('ninja', 'dojos'));
    }


    public function update(Request $request, Ninja $ninja) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:20|max:1000',
            'dojo_id' => 'required|exists:dojos,id',
        ]);

        $ninja->update($validated);

        return redirect()->route('ninjas.index', $ninja->id)
                            ->with('success', 'Ninja updated successfully');
    }

} // This is the ONLY brace that should be at the very bottom