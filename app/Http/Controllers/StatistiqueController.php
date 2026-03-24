<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    public function index()
{
    // أكثر الأجهزة تعرضاً للأعطال
    $topPannes = Materiel::withCount('pannes')
        ->orderByDesc('pannes_count')
        ->limit(5)->get();

    // أكثر قطع الغيار استعمالاً
    $topPieces = Piece::withCount('reparations')
        ->orderByDesc('reparations_count')
        ->limit(5)->get();

    return view('statistiques.index', compact('topPannes', 'topPieces'));
}
}
