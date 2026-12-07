<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Project;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProjects = Project::count();
        $totalArticles = Article::count();
        $totalGalleries = Gallery::count();
        $companyProfile = CompanyProfile::first();
        $recentProjects = Project::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProjects',
            'totalArticles',
            'totalGalleries',
            'companyProfile',
            'recentProjects'
        ));
    }
}