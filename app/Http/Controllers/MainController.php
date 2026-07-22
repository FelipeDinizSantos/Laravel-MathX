<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function gerarExercicios(Request $request)
    {
        //
    }

    public function imprimirExercicios() 
    {
        //
    }

    public function exportarExercicios()
    {
        // 
    }
}