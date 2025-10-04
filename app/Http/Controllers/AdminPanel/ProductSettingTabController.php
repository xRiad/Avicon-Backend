<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\ProductSettingFieldValue;
use App\Models\ProductSettingFieldValueTranslate;
use App\Models\ProductSettingTab;
use App\Models\ProductSettingTabTranslate;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use App\Validations\ProductSettingTab\StoreProductSettingTab;
use App\Validations\ProductSettingTab\UpdateProductSettingTab;
use Illuminate\Support\Facades\Log;

class ProductSettingTabController extends Controller
{
    public function index($locale, $product_id, Request $request)
    {
        App::setLocale($locale);
        Log::info($product_id);
        // $items = ProductSettingTab::with([
        //     'translations' => fn($q) => $q->where('locale', $locale),
        //     'productSettingFieldsValues.translations' => fn($q) => $q->where('locale', $locale),
        // ])
        // ->orderBy('order')
        // ->paginate($request->get('per_page', 10));

        $query = ProductSettingTab::with(['translations' => function($q) {
            $q->select('id', 'product_setting_tab_id', 'locale', 'title');
        }])->where('product_id', $product_id);
    
        $items = $query->orderBy('order')->paginate($request->get('per_page', 10));
    
        // Əgər faq yoxdursa avtomatik bir boş faq və tərcümələr yarat
        if ($items->total() === 0) {
            $createElement = ProductSettingTab::create([
                'product_id' => $product_id,
                'status' => true,
                'order' => 0
            ]);
    
            $locales = Language::pluck('lang_code')->toArray();
    
            foreach ($locales as $loc) {
                ProductSettingTabTranslate::create([
                    'product_setting_tab_id' => $createElement->id,
                    'locale' => $loc,
                    'title' => '',
                ]);
            }
    
            $createElement2 = ProductSettingFieldValue::create([
                'product_setting_tab_id' => $createElement->id,
                'product_id' => $product_id,
            ]);


            foreach ($locales as $loc) {
                ProductSettingFieldValueTranslate::create([
                    'product_setting_field_value_id' => $createElement2->id,
                    'locale' => $loc,
                    'field' => '',
                    'value' => '',
                ]);
            }

            // Yenidən query
            $items = ProductSettingTab::with(['translations' => function($q) {
                $q->select('id', 'product_setting_tab_id', 'locale', 'title');
            }])
            ->where('product_id', $product_id)
            ->orderBy('order')->paginate($request->get('per_page', 10));
        } else {
            $locales = Language::pluck('lang_code')->toArray();

            foreach ($items as $item) {
                foreach ($locales as $locale) {
                    ProductSettingTabTranslate::firstOrCreate(
                        [
                            'product_setting_tab_id' => $item->id,
                            'locale' => $locale,
                        ],
                        [
                            'title' => '',
                        ]
                    );
                }

                $fieldsValues = ProductSettingFieldValue::where([
                    'product_setting_tab_id' => $item->id,
                    'product_id' => $product_id,
                ])->get();

                foreach ($fieldsValues as $value) {
                    foreach ($locales as $locale) {
                        ProductSettingFieldValueTranslate::firstOrCreate(
                            [
                                'product_setting_field_value_id' => $value->id,
                                'locale' => $locale,
                            ],
                            [
                                'field' => '',
                                'value' => '',
                            ]
                        );
                    }
                }
            }
    
            $items = ProductSettingTab::with(['translations' => function($q) {
                $q->select('id', 'product_setting_tab_id', 'locale', 'title');
            }])
            ->where('product_id', $product_id)
            ->orderBy('order')->paginate($request->get('per_page', 10));
        }

        return response()->json(['success' => true, 'data' => $items]);
    }


    public function store($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        // Валидировать надо значения с обоих модолей. Стоит редактировать
        $data = StoreProductSettingTab::validate($request);

        // return response()->json(['success' => true, 'data' => $data], 201);


        $item = ProductSettingTab::create([
            'product_id' => $data['product_id'],
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
        ]);

        // Product ile tab arasındaki ilişkiyi kur
        $item->products()->attach($data['product_id']);


        foreach ($data['translations'] as $loc => $trans) {
            ProductSettingTabTranslate::create([
                'product_setting_tab_id' => $item->id,
                'title' => $trans['title'] ?? null,
                'locale' => $loc
            ]);
        }

        foreach ($data['product_setting_fields_values'] as $index => $value) {
            $fieldValue = ProductSettingFieldValue::create([
                'product_setting_tab_id' => $item->id,
                'product_id' => $data['product_id']
            ]);    
            foreach ($value['translations'] as $loc => $trans) {
                ProductSettingFieldValueTranslate::create([
                    'product_setting_field_value_id' => $fieldValue->id,
                    'product_id' => $data['product_id'],
                    'field' => $trans['field'],
                    'value' => $trans['value'],
                    'locale' => $loc
                ]);    
            }
        }

        return response()->json(['success' => true, 'data' => $item->load('translations', 'productSettingFieldsValues.translations')], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item_1 = ProductSettingTab::with(['translations', 'productSettingFieldsValues.translations'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item_1
        ]);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = ProductSettingTab::with('productSettingFieldsValues')->findOrFail($id);

        // Подредачить валидацию
        // return response()->json(['success' => true, 'data' => $request->all()]);
        $data = UpdateProductSettingTab::validate($request);
        
        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
        ]);

        // Product ile tab arasındaki ilişkiyi güncelle
        $item->products()->sync([$data['product_id']]);

        foreach ($data['translations'] as $loc => $trans) {
            ProductSettingTabTranslate::updateOrCreate(
            ['product_setting_tab_id' => $item->id, 'locale' => $loc],
            [
                'title' => $trans['title'] ?? null,
            ]);
        }

        foreach($data['product_setting_fields_values'] as $key => $value) {
            // product_setting_fields_values[0][translations][ru][field]  1
            // product_setting_fields_values[0][translations][ru][value]  2

            // return response()->json(['success' => true, 'tab_id' => $value['id']]);

            $productSettingFieldValue = ProductSettingFieldValue::where('id', $value['id'])
                ->where('product_setting_tab_id', $item->id)
                ->where('product_id', $data['product_id'])
                ->firstOrFail();

            foreach($value['translations'] as $loc => $trans) {
                ProductSettingFieldValueTranslate::updateOrCreate(
                    ['product_setting_field_value_id' => $productSettingFieldValue->id ,'locale' => $loc],
                    [
                        'field' => $trans['field'],  
                        'value' => $trans['value'] 
                    ]
                );
            }
        }

        return response()->json(['success' => true, 'data' => $item->load('translations', 'productSettingFieldsValues.translations')]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $item = ProductSettingTab::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('products');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:product_setting_tabs,id',
        ])['ids'];

        ProductSettingTab::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Deleted selected']);
    }

    public function reorder (Request $request) {
        $this->clear_front_cache('products');
        foreach ($request['order'] as $index => $item) {
            ProductSettingTab::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
