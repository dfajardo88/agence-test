<?php

namespace App\Http\Controllers;

use App\Models\CaoUsuario;
use App\Models\CaoFatura;
use App\Models\CaoSalario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ConsultoresController extends Controller
{
    public function index(): Response
    {
        $consultores = CaoUsuario::whereHas('permissoes', function ($query) {
            $query->where('co_sistema', 1)
                  ->where('in_ativo', 'S')
                  ->whereIn('co_tipo_usuario', [0, 1, 2]);
        })        
        ->select('co_usuario', 'no_usuario', 'nu_matricula', 'no_email', 'nu_telefone')
        ->get();

        return Inertia::render('Consultores', [
            'consultores' => $consultores
        ]);
    }

    public function generarReporte(Request $request)
    {
        $consultores = $request->input('consultores', []);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $placeholders = str_repeat('?,', count($consultores) - 1) . '?';
        
        $reporte = DB::select("
            SELECT 
                u.co_usuario,
                u.no_usuario,
                DATE_FORMAT(f.data_emissao, '%Y-%m') as periodo,
                COALESCE(SUM(f.valor - (f.valor * f.total_imp_inc / 100)), 0) as receita_liquida,
                COALESCE(SUM((f.valor - (f.valor * f.total_imp_inc / 100)) * f.comissao_cn / 100), 0) as comissao,
                COALESCE(MAX(s.brut_salario), 0) as custo_fixo
            FROM cao_usuario u
            INNER JOIN cao_os os ON u.co_usuario = os.co_usuario
            INNER JOIN cao_fatura f ON os.co_os = f.co_os
                AND (? IS NULL OR f.data_emissao >= ?)
                AND (? IS NULL OR f.data_emissao <= ?)
            LEFT JOIN cao_salario s ON u.co_usuario = s.co_usuario
            WHERE u.co_usuario IN ({$placeholders})
                AND f.data_emissao IS NOT NULL
            GROUP BY u.co_usuario, u.no_usuario, DATE_FORMAT(f.data_emissao, '%Y-%m')
            ORDER BY u.no_usuario, periodo
        ", array_merge(
            [$fechaInicio, $fechaInicio, $fechaFin, $fechaFin],
            $consultores
        ));

        // Calcular lucro
        $reporteConLucro = collect($reporte)->map(function ($item) {
            $item->lucro = $item->receita_liquida - ($item->custo_fixo + $item->comissao);
            return $item;
        });

        return response()->json([
            'reporte' => $reporteConLucro
        ]);
    }

    public function generarGrafico(Request $request)
    {
        $consultores = $request->input('consultores', []);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $placeholders = str_repeat('?,', count($consultores) - 1) . '?';
        
        // Obtener datos de receita líquida por consultor y período
        $datos = DB::select("
            SELECT 
                u.co_usuario,
                u.no_usuario,
                DATE_FORMAT(f.data_emissao, '%Y-%m') as periodo,
                COALESCE(SUM(f.valor - (f.valor * f.total_imp_inc / 100)), 0) as receita_liquida
            FROM cao_usuario u
            INNER JOIN cao_os os ON u.co_usuario = os.co_usuario
            INNER JOIN cao_fatura f ON os.co_os = f.co_os
                AND (? IS NULL OR f.data_emissao >= ?)
                AND (? IS NULL OR f.data_emissao <= ?)
            WHERE u.co_usuario IN ({$placeholders})
                AND f.data_emissao IS NOT NULL
            GROUP BY u.co_usuario, u.no_usuario, DATE_FORMAT(f.data_emissao, '%Y-%m')
            ORDER BY periodo, u.no_usuario
        ", array_merge(
            [$fechaInicio, $fechaInicio, $fechaFin, $fechaFin],
            $consultores
        ));

        // Calcular costo fijo promedio
        $costoFijoPromedio = DB::select("
            SELECT AVG(s.brut_salario) as promedio
            FROM cao_salario s
            WHERE s.co_usuario IN ({$placeholders})
        ", $consultores)[0]->promedio ?? 0;

        // Organizar datos para el gráfico
        $periodos = collect($datos)->pluck('periodo')->unique()->sort()->values();
        $consultoresData = collect($datos)->groupBy('no_usuario');
        
        $datasets = [];
        $colores = ['#FF6600', '#660000', '#000099', '#006600', '#FF9900', '#990099'];
        $colorIndex = 0;

        foreach ($consultoresData as $nombreConsultor => $datosConsultor) {
            $valores = [];
            foreach ($periodos as $periodo) {
                $valor = $datosConsultor->where('periodo', $periodo)->first();
                $valores[] = $valor ? $valor->receita_liquida : 0;
            }
            
            $datasets[] = [
                'label' => $nombreConsultor,
                'data' => $valores,
                'backgroundColor' => $colores[$colorIndex % count($colores)],
                'type' => 'bar'
            ];
            $colorIndex++;
        }

        // Agregar línea de costo fijo promedio
        $datasets[] = [
            'label' => 'Custo Fixo Médio',
            'data' => array_fill(0, count($periodos), $costoFijoPromedio),
            'borderColor' => '#FF0000',
            'backgroundColor' => 'transparent',
            'type' => 'line',
            'borderWidth' => 3
        ];

        return response()->json([
            'periodos' => $periodos,
            'datasets' => $datasets,
            'costoFijoPromedio' => $costoFijoPromedio
        ]);
    }

    public function generarPizza(Request $request)
    {
        $consultores = $request->input('consultores', []);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $placeholders = str_repeat('?,', count($consultores) - 1) . '?';
        
        // Obtener receita líquida total por consultor
        $datos = DB::select("
            SELECT 
                u.co_usuario,
                u.no_usuario,
                COALESCE(SUM(f.valor - (f.valor * f.total_imp_inc / 100)), 0) as receita_liquida_total
            FROM cao_usuario u
            INNER JOIN cao_os os ON u.co_usuario = os.co_usuario
            INNER JOIN cao_fatura f ON os.co_os = f.co_os
                AND (? IS NULL OR f.data_emissao >= ?)
                AND (? IS NULL OR f.data_emissao <= ?)
            WHERE u.co_usuario IN ({$placeholders})
                AND f.data_emissao IS NOT NULL
            GROUP BY u.co_usuario, u.no_usuario
            ORDER BY receita_liquida_total DESC
        ", array_merge(
            [$fechaInicio, $fechaInicio, $fechaFin, $fechaFin],
            $consultores
        ));

        // Calcular total general
        $totalGeneral = collect($datos)->sum('receita_liquida_total');

        // Calcular porcentajes
        $datosConPorcentaje = collect($datos)->map(function ($item) use ($totalGeneral) {
            $porcentaje = $totalGeneral > 0 ? ($item->receita_liquida_total / $totalGeneral) * 100 : 0;
            return [
                'consultor' => $item->no_usuario,
                'receita_liquida' => $item->receita_liquida_total,
                'porcentaje' => round($porcentaje, 2)
            ];
        });

        return response()->json([
            'datos' => $datosConPorcentaje,
            'total' => $totalGeneral
        ]);
    }
}
