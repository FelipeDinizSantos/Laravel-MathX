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

    private function validarData(Request $request): void
    {
        $request->validate([
            'check_sum' => 'required_without_all:check_subtraction, check_multiplication, check_division',
            'check_subtraction' => 'required_without_all:check_sum, check_multiplication, check_division',
            'check_multiplication' => 'required_without_all:check_sum, check_subtraction, check_division',
            'check_division' => 'required_without_all:check_sum, check_subtraction, check_multiplication',
            'number_one' => 'required|integer|min:0|max:999',
            'number_two' => 'required|integer|min:0|max:999',
            'number_exercises' => 'required|integer|min:0|max:50',
        ]);
    }

    public function gerarExercicios(Request $request)
    {
        $this->validarData($request);

        dd($request->all());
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