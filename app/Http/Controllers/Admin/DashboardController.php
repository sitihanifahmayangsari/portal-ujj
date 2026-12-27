<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'faqs' => Faq::count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'study_programs' => StudyProgram::count(),
                'categories' => FaqCategory::count(),
            ],
            'recentFaqs' => Faq::query()->with('category')->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
