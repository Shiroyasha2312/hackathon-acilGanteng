<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;

class RecommendationController extends Controller
{
    public function index()
    {
        $service = new RecommendationService();
        $recommendations = $service->generate();

        return view('recommendations.index', compact('recommendations'));
    }
}
