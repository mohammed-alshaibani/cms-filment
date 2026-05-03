<?php

namespace App\Http\Controllers;

use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Post;
use App\Models\Partner;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $data = Cache::remember('homepage_data', now()->addHours(12), function () {
            return [
                'services'    => Service::active()->get(),
                'steps'       => ProcessStep::ordered()->get(),
                'testimonials'=> Testimonial::active()->get(),
                'projects'    => Project::active()->limit(6)->get(),
                'posts'       => Post::published()->limit(3)->get(),
                'partners'    => Partner::active()->get(),
            ];
        });

        return view('welcome', $data);
    }
}
