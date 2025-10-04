<?php

namespace App\Services\AdminPanel;

use App\Models\AboutUsDynamicData;
use App\Models\AboutUsDynamicDataTranslate;

class AboutUsDynamicDataService
{
    public function listPaginated(string $locale, int $perPage = 10)
    {
        return AboutUsDynamicData::with([
            'translations' => fn($q) => $q->where('locale', $locale)
        ])
        ->orderBy('order')
        ->paginate($perPage);
    }
    public function create(array $data): AboutUsDynamicData
    {
        $item = AboutUsDynamicData::create([
            'status' => $data['status'] ?? true,
            'order' => $data['order'] ?? 0,
            'slug' => $data['slug'] ?? '',
        ]);

        foreach ($data['translations'] as $locale => $translation) {
            AboutUsDynamicDataTranslate::create([
                'about_us_dynamic_data_id' => $item->id,
                'locale' => $locale,
                'title' => $translation['title'],
            ]);
        }

        return $item->load('translations');
    }
    public function findWithTranslations(int $id): AboutUsDynamicData
    {
        return AboutUsDynamicData::with('translations')->findOrFail($id);
    }
    public function update(AboutUsDynamicData $item, array $data): AboutUsDynamicData
    {
        $item->update([
            'status' => $data['status'] ?? $item->status,
            'order' => $data['order'] ?? $item->order,
            'slug' => $data['slug'] ?? $item->slug,
        ]);

        if (!empty($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                AboutUsDynamicDataTranslate::updateOrCreate(
                    ['about_us_dynamic_data_id' => $item->id, 'locale' => $locale],
                    ['title' => $translation['title']]
                );
            }
        }

        return $item->load('translations');
    }

    public function delete(int $id): void
    {
        AboutUsDynamicData::findOrFail($id)->delete();
    }

    public function deleteMany(array $ids): void
    {
        AboutUsDynamicData::whereIn('id', $ids)->delete();
    }

    public function reorder(array $orderData): void
    {
        foreach ($orderData as $index => $item) {
            AboutUsDynamicData::where('id', $item['id'])->update(['order' => $index]);
        }
    }
}
