<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\SolutionFaq;
use App\Models\SolutionFaqTranslate;
use App\Models\Solution;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\SolutionFaq\StoreSolutionFaq;
use App\Validations\SolutionFaq\UpdateSolutionFaq;
use App\Validations\SolutionFaq\DeleteSelectedSolutionFaq;

class SolutionFaqController extends Controller
{
    public function index($locale, $solution_id, Request $request)
    {
        App::setLocale($locale);
    
        $solution = Solution::findOrFail($solution_id);
    
        $query = SolutionFaq::with(['translations' => function($q) {
            $q->select('id', 'solution_faq_id', 'locale', 'question', 'answer');
        }])->where('solution_id', $solution_id);
    
        $items = $query->orderBy('order')->paginate($request->get('per_page', 10));
    
        // Əgər faq yoxdursa avtomatik bir boş faq və tərcümələr yarat
        if ($items->total() === 0) {
            $faq = SolutionFaq::create([
                'solution_id' => $solution_id,
                'status' => true,
                'order' => 0
            ]);
    
            $locales = Language::pluck('lang_code')->toArray();
    
            foreach ($locales as $loc) {
                SolutionFaqTranslate::create([
                    'solution_faq_id' => $faq->id,
                    'locale' => $loc,
                    'question' => '',
                    'answer' => ''
                ]);
            }
    
            // Yenidən query
            $items = SolutionFaq::with(['translations' => function($q) {
                $q->select('id', 'solution_faq_id', 'locale', 'question', 'answer');
            }])->where('solution_id', $solution_id)
            ->orderBy('order')->paginate($request->get('per_page', 10));
        } else {
            // Mövcud faq-ların dilləri tamdırmı yoxla
            $locales = Language::pluck('lang_code')->toArray();
            foreach ($items as $item) {
                foreach ($locales as $loc) {
                    SolutionFaqTranslate::firstOrCreate([
                        'solution_faq_id' => $item->id,
                        'locale' => $loc,
                    ], [
                        'question' => '',
                        'answer' => ''
                    ]);
                }
            }
    
            $items = SolutionFaq::with(['translations' => function($q) {
                $q->select('id', 'solution_faq_id', 'locale', 'question', 'answer');
            }])->where('solution_id', $solution_id)
            ->orderBy('order')->paginate($request->get('per_page', 10));
        }
    
        return response()->json(['success' => true, 'data' => $items]);
    }
    

    public function store($locale, Request $request)
    {
        App::setLocale($locale);

        $data = StoreSolutionFaq::validate($request);
        $faq = SolutionFaq::create([
            'solution_id' => $data['solution_id'],
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            SolutionFaqTranslate::create([
                'solution_faq_id' => $faq->id,
                'locale' => $loc,
                'question' => $trans['question'],
                'answer' => $trans['answer'],
            ]);
        }

        return response()->json(['success' => true, 'data' => $faq->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $faq = SolutionFaq::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $faq]);
    }

    public function update($locale, Request $request, $id)
    {
        App::setLocale($locale);

        $faq = SolutionFaq::findOrFail($id);

        $data = UpdateSolutionFaq::validate($request);

        $faq->update([
            'solution_id' => $data['solution_id'],
            'status' => $data['status'] ?? $faq->status,
            'order' => $data['order'] ?? $faq->order,
        ]);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $loc => $trans) {
                SolutionFaqTranslate::updateOrCreate(
                    ['solution_faq_id' => $faq->id, 'locale' => $loc],
                    [
                        'question' => $trans['question'],
                        'answer' => $trans['answer'],
                    ]
                );
            }
        }

        return response()->json(['success' => true, 'data' => $faq->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        App::setLocale($locale);

        $faq = SolutionFaq::findOrFail($id);
        $faq->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        App::setLocale($locale);

        $data = DeleteSelectedSolutionFaq::validate($request);

        SolutionFaq::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Selected deleted']);
    }

    public function reorder (Request $request) {

        foreach ($request['order'] as $index => $item) {
            SolutionFaq::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
