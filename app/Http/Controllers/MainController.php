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

    private function gerarExercicio(int $index, array $operacoes, int $min, int $max): array
    {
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

        return [
            'operacao' => $operacao,
            'exercicio_numero' => str_pad($index, 2, '0', STR_PAD_LEFT),
            'exercicio' => $exercicio,
            'solucao' => $exercicio . ' ' . $solucao,
        ];
    }

    private function gravarExerciciosSessao(array $exercicios): void
    {
        session([
            'exercicios' => $exercicios
        ]);
    }

    public function gerarExercicios(Request $request): View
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
            $exercicios[] = $this->gerarExercicio($i, $operacoes, $min, $max);
        }

        $this->gravarExerciciosSessao($exercicios);

        return view('operacoes', [
            'exercicios' => $exercicios
        ]);
    }

    public function imprimirExercicios()
    {
        if (!session()->has('exercicios')) {
            return redirect()->route('index');
        }

        $exercicios = session('exercicios');

        echo '<pre>';
        echo '<h1> Exercícios de Matemática (' . env('APP_NAME') . ')</h1>';
        echo '<hr />';

        foreach ($exercicios as $exercicio) {
            echo '<h2> <small> ' . $exercicio['exercicio_numero'] . ' >> </small> ' . $exercicio['exercicio'] . ' </h2>';
        }

        echo '<hr />';
        echo '<small>Soluções</small><br />';

        foreach ($exercicios as $exercicio) {
            echo '<small> ' . $exercicio['exercicio_numero'] . ' >> ' . $exercicio['exercicio'] . ' ' . $exercicio['solucao'] . '</small></br>';
        }
    }

    public function exportarExercicios()
    {
        if (!session()->has('exercicios')) {
            return redirect()->route('index');
        }

        $exercicios = session('exercicios');

        $filename = 'exercicios_' . env('APP_NAME') . '_' . date('YmdHis') . '.txt';
        $content = '';

        foreach ($exercicios as $exercicio) {
            $content .= $exercicio['exercicio_numero'] . ' > ' . $exercicio['exercicio'] .  "\n";
        }

        $content .= "\n";
        $content .= 'Soluções' . "\n" . str_repeat('-', 20) . "\n";
        foreach ($exercicios as $exercicio) {
            $content .= $exercicio['exercicio_numero'] . ' > ' . $exercicio['solucao'] . "\n";
        }

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attechment; filename= "' . $filename . '"');
    }
}
