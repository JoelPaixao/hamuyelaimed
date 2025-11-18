<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\News;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
    //
    public function noticia()
    {
        ini_set('max_execution_time', 300);

        $response['noticias'] = News::with('category')->orderBy('id', 'DESC')->get();

        $pdf = Pdf::loadView('relatorios.news', $response)->setPaper('a3', 'portrait');

        return $pdf->download('relatorio_noticia.pdf');
    }
}
