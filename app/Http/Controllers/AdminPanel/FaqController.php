<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqTranslate;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Faq\StoreFaq;
use App\Validations\Faq\UpdateFaq;
use App\Validations\Faq\DeleteSelectedFaq;

class FaqController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);
    
        $query = Faq::with(['translations' => function($q) {
            $q->select('id', 'faq_id', 'locale', 'question', 'answer');
        }]);
    
        $items = $query->orderBy('order')->paginate($request->get('per_page', 10));
    
        // Əgər faq yoxdursa avtomatik bir boş faq və tərcümələr yarat
        if ($items->total() === 0) {
            $faq = Faq::create([
                'status' => true,
                'order' => 0
            ]);
    
            $locales = Language::pluck('lang_code')->toArray();
    
            foreach ($locales as $loc) {
                FaqTranslate::create([
                    'faq_id' => $faq->id,
                    'locale' => $loc,
                    'question' => '',
                    'answer' => ''
                ]);
            }
    
            // Yenidən query
            $items = Faq::with(['translations' => function($q) {
                $q->select('id', 'faq_id', 'locale', 'question', 'answer');
            }])->orderBy('order')->paginate($request->get('per_page', 10));
        } else {
            // Mövcud faq-ların dilləri tamdırmı yoxla
            $locales = Language::pluck('lang_code')->toArray();
            foreach ($items as $item) {
                foreach ($locales as $loc) {
                    FaqTranslate::firstOrCreate([
                        'faq_id' => $item->id,
                        'locale' => $loc,
                    ], [
                        'question' => '',
                        'answer' => ''
                    ]);
                }
            }
    
            $items = Faq::with(['translations' => function($q) {
                $q->select('id', 'faq_id', 'locale', 'question', 'answer');
            }])->orderBy('order')->paginate($request->get('per_page', 10));
        }
    
        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('faqs');
        App::setLocale($locale);

        $data = StoreFaq::validate($request);
        $faq = Faq::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            FaqTranslate::create([
                'faq_id' => $faq->id,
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

        $faq = Faq::with('translations')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $faq]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('faqs');
        App::setLocale($locale);

        $faq = Faq::findOrFail($id);

        $data = UpdateFaq::validate($request);

        $faq->update([
            'status' => $data['status'] ?? $faq->status,
            'order' => $data['order'] ?? $faq->order,
        ]);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $loc => $trans) {
                FaqTranslate::updateOrCreate(
                    ['faq_id' => $faq->id, 'locale' => $loc],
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
        $this->clear_front_cache('faqs');
        App::setLocale($locale);

        $faq = Faq::findOrFail($id);
        $faq->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('faqs');
        App::setLocale($locale);

        $data = DeleteSelectedFaq::validate($request);

        Faq::whereIn('id', $data['ids'])->delete();

        return response()->json(['success' => true, 'message' => 'Selected deleted']);
    }
}
