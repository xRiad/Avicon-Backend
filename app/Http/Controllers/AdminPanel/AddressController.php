<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\AddressTranslate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Validations\Address\StoreAddress;
use App\Validations\Address\UpdateAddress;

class AddressController extends Controller
{
    public function index($locale, Request $request)
    {
        App::setLocale($locale);

        $addresses = Address::with(['translations' => function ($query) use ($locale) {
            $query->where('locale', $locale);
        }])->orderBy('order')->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully',
            'data' => $addresses
        ]);
    }

    public function store($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $data = StoreAddress::validate($request);

        $address = Address::create([
            'address_type' => $data['address_type'],
            'status' => $data['status'] ?? 1,
            'order' => $data['order'] ?? 0,
            'url' => $data['url'] ?? '',
        ]);

        foreach ($data['address'] as $loc => $val) {
            AddressTranslate::create([
                'address_id' => $address->id,
                'locale' => $loc,
                'address' => $val,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully',
            'data' => $address->load('translations')
        ], 201);
    }

    public function show($locale, $id)
    {
        App::setLocale($locale);

        $address = Address::with('translations')->findOrFail($id);

        // translations array-i sadələşdir address[key]=value formatına çevir
        $translations = [];
        foreach ($address->translations as $translation) {
            $translations[$translation->locale] = $translation->address;
        }

        // Nəticə strukturu
        $result = [
            'address_type' => $address->address_type,
            // 'status' => (bool) $address->status,
            'status' => $address->status,
            'order' => $address->order,
            'url' => $address->url,
            'address' => $translations
        ];

        return response()->json([
            'success' => true,
            'message' => 'Address details fetched successfully',
            'data' => $result
        ]);
    }


    public function update($locale, Request $request, $id)
    {
        $this->clear_front_cache('site_info');

        App::setLocale($locale);

        $address = Address::findOrFail($id);

        $data = UpdateAddress::validate($request);

        $address->update($data);
        $data = $request->all();
        if (isset($data['address'])) {
            foreach ($data['address'] as $loc => $translation) {
                AddressTranslate::updateOrCreate(
                    ['address_id' => $id, 'locale' => $loc],
                    ['address' => $translation]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => $address->load('translations')
        ]);
    }

    public function destroy($locale, $id)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $address = Address::findOrFail($id);
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }

    public function deleteSelected($locale, Request $request)
    {
        $this->clear_front_cache('site_info');
        App::setLocale($locale);

        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:addresses,id',
        ])['ids'];

        Address::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Selected addresses deleted successfully'
        ]);
    }

    public function reorder (Request $request) {

        $this->clear_front_cache('site_info');
        foreach ($request['order'] as $index => $item) {
            Address::where('id', $item['id'])->update(['order' => $index]);
        }

        return response()->json(['success' => true, 'message' => 'Records were reordered']);
    }
}
