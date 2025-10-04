<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\BenefitsOfOurSolution;
use App\Models\Language;
use App\Models\Solution;
use App\Models\BenefitOfOurSolutionTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\BenefitsOfOurSolution\StoreBenefitsOfOurSolution;
use App\Validations\BenefitsOfOurSolution\UpdateBenefitsOfOurSolution;
use App\Validations\BenefitsOfOurSolution\DeleteSelectedBenefitsOfOurSolution;

class BenefitsOfOurSolutionController extends Controller
{
    public function index($locale, $solution_id, Request $request)
    {
        App::setLocale($locale);

        $solution = Solution::findOrFail($solution_id);
        $query = BenefitsOfOurSolution::with(['translations' => function ($q) {
            $q->select('id', 'benefits_of_our_solution_id', 'locale', 'title', 'description', 'icon_alt_text');
        }])->where('solution_id', $solution_id);

        $items = $query->orderBy('id', 'desc')->paginate($request->get('per_page', 10));

        if ($items->total() === 0) {
            $item = BenefitsOfOurSolution::create([
                'icon' => null,
                'solution_id' => $solution_id,
            ]);

            $locales = Language::pluck('lang_code')->toArray();
            foreach ($locales as $loc) {
                BenefitOfOurSolutionTranslate::create([
                    'benefits_of_our_solution_id' => $item->id,
                    'locale' => $loc,
                    'title' => '',
                    'description' => '',
                    'icon_alt_text' => '',
                ]);
            }

            $items = BenefitsOfOurSolution::with(['translations' => function ($q) {
                $q->select('id', 'benefits_of_our_solution_id', 'locale', 'title', 'description', 'icon_alt_text');
            }])->where('solution_id', $solution_id)->orderBy('id', 'desc')->paginate($request->get('per_page', 10));
        } else {
            $locales = Language::pluck('lang_code')->toArray();
            foreach ($items as $item) {
                foreach ($locales as $loc) {
                    BenefitOfOurSolutionTranslate::firstOrCreate([
                        'benefits_of_our_solution_id' => $item->id,
                        'locale' => $loc,
                    ], [
                        'title' => '',
                        'description' => '',
                        'icon_alt_text' => '',
                    ]);
                }
            }

            $items = BenefitsOfOurSolution::with(['translations' => function ($q) {
                $q->select('id', 'benefits_of_our_solution_id', 'locale', 'title', 'description', 'icon_alt_text');
            }])->where('solution_id', $solution_id)->orderBy('id', 'desc')->paginate($request->get('per_page', 10));
        }

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);

        $data = StoreBenefitsOfOurSolution::validate($request);
        $iconPath = $request->file('icon')?->store('benefits/icons', 'public');

        $item = BenefitsOfOurSolution::create([
            'icon' => $iconPath,
            'solution_id' => $data['solution_id'],
            'status' => $data['status'],
        ]);

        foreach ($data['translations'] as $loc => $trans) {
            BenefitOfOurSolutionTranslate::create([
                'benefits_of_our_solution_id' => $item->id,
                'locale' => $loc,
                'title' => $trans['title'],
                'description' => $trans['description'] ?? null,
                'icon_alt_text' => $trans['icon_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);
        $item = BenefitsOfOurSolution::with('translations')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);
        $item = BenefitsOfOurSolution::findOrFail($id);
        $data = UpdateBenefitsOfOurSolution::validate($request);

        if ($request->hasFile('icon_url')) {
            if (!empty($item->icon) && Storage::disk('public')->exists($item->icon)) {
                Storage::disk('public')->delete($item->icon);
            }
            $item->icon = $request->file('icon_url')->store('benefits/icons', 'public');
        }

        $item->solution_id = $data['solution_id'];
        $item->status = $data['status'];
        $item->save();

        foreach ($data['translations'] as $loc => $trans) {
            BenefitOfOurSolutionTranslate::updateOrCreate([
                'benefits_of_our_solution_id' => $item->id,
                'locale' => $loc,
            ], [
                'title' => $trans['title'],
                'description' => $trans['description'] ?? null,
                'icon_alt_text' => $trans['icon_alt_text'] ?? null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $item->load('translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);
        $item = BenefitsOfOurSolution::findOrFail($id);

        if (!empty($item->icon) && Storage::disk('public')->exists($item->icon)) {
            Storage::disk('public')->delete($item->icon);
        }

        $item->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('solutions');
        App::setLocale($locale);
        $data = DeleteSelectedBenefitsOfOurSolution::validate($request);
        $items = BenefitsOfOurSolution::whereIn('id', $data['ids'])->get();

        foreach ($items as $item) {
            if (!empty($item->icon) && Storage::disk('public')->exists($item->icon)) {
                Storage::disk('public')->delete($item->icon);
            }
        }

        BenefitsOfOurSolution::whereIn('id', $data['ids'])->delete();
        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('solutions');
        foreach ($request['order'] as $index => $item) {
            BenefitsOfOurSolution::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}