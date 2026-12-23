<?php

namespace App\Http\Controllers;

use App\Models\Collaboration;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Stat;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $stats = Stat::orderBy('sort_order')->orderBy('id')->get();
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $projects = Project::orderBy('sort_order')->orderBy('id')->get();
        $corporateCollabs = Collaboration::where('type', 'corporate')->orderBy('sort_order')->orderBy('id')->get();
        $governmentCollabs = Collaboration::where('type', 'government')->orderBy('sort_order')->orderBy('id')->get();

        $skills = array_values(array_filter(array_map(
            'trim',
            explode(',', $settings['skills_csv'] ?? '')
        )));

        return view('profile', compact(
            'settings',
            'slides',
            'stats',
            'services',
            'projects',
            'corporateCollabs',
            'governmentCollabs',
            'skills'
        ));
    }
}
