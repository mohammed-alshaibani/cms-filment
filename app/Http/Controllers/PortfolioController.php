<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolioItems = PortfolioItem::where('status', 'published')->orderBy('order_column')->paginate(12);
        return view('portfolio.index', compact('portfolioItems'));
    }

    public function show($slug)
    {
        $portfolioItem = PortfolioItem::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('portfolio.show', compact('portfolioItem'));
    }
}
