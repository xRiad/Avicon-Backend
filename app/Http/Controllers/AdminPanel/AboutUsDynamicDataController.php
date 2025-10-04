<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\AboutUsDynamicData;
use App\Models\AboutUsDynamicDataTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\AboutUsDynamicData\StoreAboutUsDynamicData;
use App\Validations\AboutUsDynamicData\UpdateAboutUsDynamicData;
use App\Services\AdminPanel\AboutUsDynamicDataService;

class AboutUsDynamicDataController extends Controller
{
    public function __construct(protected AboutUsDynamicDataService $service) {}

    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $items = $this->service->listPaginated(
            $locale,
            $request->get('per_page', 10)
        );

        return response()->json(['success' => true, 'data' => $items]);
    }
    public function show($locale, $id)
    {
        App::setLocale($locale);

        $item = $this->service->findWithTranslations($id);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function store($locale, Request $request)
    {
        
        $this->clear_front_cache('about_us_dynamic_data');
        App::setLocale($locale);

        $data = StoreAboutUsDynamicData::validate($request);
        $item = $this->service->create($data);

        return response()->json(['success' => true, 'data' => $item], 201);
    }

    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('about_us_dynamic_data');
        App::setLocale($locale);

        $item = AboutUsDynamicData::findOrFail($id);
        $data = UpdateAboutUsDynamicData::validate($request);

        $updated = $this->service->update($item, $data);

        return response()->json(['success' => true, 'data' => $updated]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('about_us_dynamic_data');
        App::setLocale($locale);

        $this->service->delete($id);

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('about_us_dynamic_data');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:about_us_dynamic_data,id',
        ])['ids'];

        $this->service->deleteMany($ids);

        return response()->json(['success' => true, 'message' => 'Selected records deleted']);
    }

    public function reorder(Request $request)
    {
        $this->clear_front_cache('about_us_dynamic_data');
        $this->service->reorder($request->input('order'));

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
