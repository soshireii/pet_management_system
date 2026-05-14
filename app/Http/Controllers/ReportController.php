<?php

namespace App\Http\Controllers;
use App\Models\Pet;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class ReportController extends Controller
{
    public function index(){
       $pets = Pet::all();
       return view('report.index', compact('pets'));
    }
    public function view($id){
        $pet = Pet::findOrFail($id);
        return view('report.view', compact('pet'));
    }
    public function exportPDF(){
        $pets = Pet::all();
        $data = [
            'title' => 'Pets Report',
            'pets' => $pets,
        ];
        $pdf = Pdf::loadView('report.pdf', $data)->setPaper('a4', 'portrait');
        return $pdf->download('report.pdf');
    }
}
