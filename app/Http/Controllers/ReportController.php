<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Fruit;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Fruit::query();

        // FILTER BY CATEGORY
        if ($request->category) {
            $query->where('category', $request->category);
        }

        // FILTER BY AVAILABILITY
        if ($request->availability !== null && $request->availability !== '') {
            $query->where('availability', $request->availability);
        }

        $fruits = $query->get();

        // get unique categories for filter dropdown
        $categories = Fruit::select('category')->distinct()->pluck('category');

        return view('reports.index', compact('fruits', 'categories'));
    }

    public function exportPdf()
    {
        $fruits = Fruit::all();

        $pdf = Pdf::loadView('reports.pdf', compact('fruits'));

         return $pdf->download('fruit-report.pdf');
}
}