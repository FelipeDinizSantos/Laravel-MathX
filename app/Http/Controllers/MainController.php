<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

use function PHPUnit\Framework\isFloat;

class MainController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    private function validarData(Request $request): void
    {
        $request->validate([
            'check_sum' => 'required_without_all:check_subtraction,check_multiplication,check_division',
            'check_subtraction' => 'required_without_all:check_sum,check_multiplication,check_division',
            'check_multiplication' => 'required_without_all:check_sum,check_subtraction,check_division',
            'check_division' => 'required_without_all:check_sum,check_subtraction,check_multiplication',
            'number_one' => 'required|integer|min:0|max:999|lt:number_two',
            'number_two' => 'required|integer|min:0|max:999',
            'number_exercises' => 'required|integer|min:0|max:50',
        ]);
    }

    public function gerarExercicios(Request $request)
    {
        $this->validarData($request);

        $operacoes = [];

        if ($request->check_sum) {
            $operacoes[] = 'sum';
        }
        if ($request->check_subtraction) {
            $operacoes[] = 'subtraction';
        }
        if ($request->check_multiplication) {
            $operacoes[] = 'multiplication';
        }
        if ($request->check_division) {
            $operacoes[] = 'division';
        }

        $min = $request->number_one;
        $max = $request->number_two;

        $numeroExercicios = $request->number_exercises;

        $exercicios = [];

        for ($i = 1; $i <= $numeroExercicios; $i++) {

            $operacao = $operacoes[array_rand($operacoes)];

            $numero1 = rand($min, $max);
            $numero2 = rand($min, $max);

            $exercicio = '';
            $solucao = '';

            switch ($operacao) {
                case 'sum':
                    $exercicio = "$numero1 + $numero2 =";
                    $solucao = $numero1 + $numero2;

                    break;
                case 'subtraction':
                    $exercicio = "$numero1 - $numero2 =";
                    $solucao = $numero1 - $numero2;

                    break;
                case 'multiplication':
                    $exercicio = "$numero1 x $numero2 =";
                    $solucao = $numero1 * $numero2;

                    break;

                case 'division':
                    if ($numero2 == 0) {
                        $numero2 = 1;
                    }

                    $exercicio = "$numero1 : $numero2 =";
                    $solucao = $numero1 / $numero2;

                    break;
            }

            if (is_float($solucao)) {
                round($solucao, 2);
            }

            $exercicios[] = [
                'operacao' => $operacao,
                'exercicio_numero' => $i,
                'exercicio' => $exercicio,
                'solucao' => $exercicio . ' ' . $solucao,
            ];
        }

        dd($exercicios);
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
