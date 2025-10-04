<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\NewsAndEvent;
use App\Models\Product;
use App\Models\Project;
use App\Models\Vacancy;
use App\Models\Language;

class ShowCardsController extends Controller
{
    public function index()
    {
        $pages = Page::where('status', 1)->count();
        $news_and_events = NewsAndEvent::where('status', 1)->count();
        $products = Product::where('status', 1)->count();
        $projects = Project::where('status', 1)->count();
        $vacancies = Vacancy::where('status', 1)->count();
        $languages = Language::where('status', 1)->count();
        $certificates = Certificate::where('status', 1)->count();

        return response()->json([
            'data' => [
                'pages' => $pages,
                'news_and_events' => $news_and_events,
                'products' => $products,
                'projects' => $projects,
                'vacancies' => $vacancies,
                'languages' => $languages,
                'certificates' => $certificates,
            ]
        ]);
    }
    // pages, news_and_events, products, projects, vacancies, languages, certificates
}
