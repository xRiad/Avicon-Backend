<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\SolutionFaq;
use App\Models\SolutionFaqTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SolutionFaqController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $faqs = SolutionFaq::with(['translations' => fn($q) => $q->where('locale', $locale)])
            ->orderBy('order')
            ->paginate($request->get('per_page', 10));

        return response()->json(['success' => true, 'data' => $faqs]);
    }

    public function store($locale, Request $request)
    {
        App::setLocale($locale);

        $data = $request->validate([
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'required|array',
            'translations.*.question' => 'required|string',
            'translations.*.answer' => 'required|string',
        ]);

        $faq = SolutionFaq::create([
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

        $data = $request->validate([
            'status' => 'boolean',
            'order' => 'integer',
            'translations' => 'sometimes|required|array',
            'translations.*.question' => 'required|string',
            'translations.*.answer' => 'required|string',
        ]);

        $faq->update([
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

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:solution_faqs,id',
        ])['ids'];

        SolutionFaq::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Selected deleted']);
    }
}
