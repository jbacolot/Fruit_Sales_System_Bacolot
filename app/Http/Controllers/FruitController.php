<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Fruit;
use Illuminate\Http\Request;

class FruitController extends Controller
{   
    //READ (list all fruits)
    public function index(){
        $fruits = Fruit::all();

        return view('fruits.index', compact('fruits'));
    }

    //show create form
    public function create(){
        return view('fruits.create');
    }
    
    //store new fruit
    public function store(Request $request){

        $request->validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required',
        ]);

        Fruit::create($request->only([
            'fruit_name',
            'category',
            'price_per_kg',
            'stock_quantity',
            'description',
            'availability'
            ]));

        return redirect()->route('fruits.index')->with('success', 'Fruit created succesfully!');
    }

    //show single fruit
    public function show($id){
        $fruit = Fruit::findOrFail($id);

        return view('fruits.show', compact('fruit'));
    }

    //edit fruit
    public function edit($id){
        $fruit = Fruit::findOrFail($id);

        return view('fruits.edit',compact('fruit'));
    }

    //update fruit
    public function update(Request $request, $id){

        $request->validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required',
        ]);

        $fruit = Fruit::findOrFail($id);

        $fruit->update($request->only([
            'fruit_name',
            'category',
            'price_per_kg',
            'stock_quantity',
            'description',
            'availability'
        ]));

        return redirect()->route('fruits.index')->with('success', 'Fruit updated succesfully!');


    }

    //delete fruit
    public function destroy($id){
        $fruit = Fruit::findOrFail($id);

        $fruit->delete();

        return redirect()->route('fruits.index')->with('success', 'Fruit deleted succesfully!');
    }

     


    public function exportPdf()
    {
        $fruits = Fruit::all();

        $pdf = Pdf::loadView('reports.pdf', compact('fruits'));

         return $pdf->download('fruit-report.pdf');
}

    

}
