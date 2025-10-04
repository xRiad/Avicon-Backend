<?php

namespace App\Services\AdminPanel;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductImageTranslate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductImageHandlerService
{

    // ⚠️ Note: Miri Kerim should always send an "images" array, 
    // even when an image input is left empty. 
    // In such cases, each item should still include at least: { id, is_main }.

    // ✅ Logic Overview for Image Handling:
    // 1. image_url + is_main + id   → Replace existing image and update main flag if needed
    // 2. image_url + no id          → Upload and create a new image
    // 3. No image_url + id + is_main → Only update which image is marked as "main"
    public function handleImages(array $images, Product $product)
    {
        foreach ($images as $imageData) {

            $hasImage = isset($imageData['image_url']) && $imageData['image_url']->isValid();
            $isMain = isset($imageData['is_main']) && $imageData['is_main'] == '1';

            // Case 1: Only is_main is sent (no new image upload)

            if (!$hasImage && isset($imageData['id'])) {

                if($isMain) {
                    $this->setImageAsMain($product->id, $imageData['id']);
                }


                $this->createTranslations($imageData['id'], $imageData['translations'] ?? []);
                continue;
            }

            // Case 2: Image is being uploaded
            if ($hasImage) {

                $hash = md5_file($imageData['image_url']->getRealPath());
                $shouldReplace = false;

                if (isset($imageData['id'])) {
                    $existingImage = ProductImage::where('product_id', $product->id)
                        ->where('id', $imageData['id'])
                        ->first();

                    if ($existingImage && $existingImage->image_hash !== $hash) {
                        Storage::disk('public')->delete($existingImage->image);
                        $existingImage->delete();
                        $shouldReplace = true;
                    }
                }

                // Case 2a: Create or replace image
                if (!isset($imageData['id']) || $shouldReplace) {
                    $exists = ProductImage::where('product_id', $product->id)
                        ->where('image_hash', $hash)
                        ->exists();

                    if (!$exists) {
                        $path = $imageData['image_url']->store('Products', 'public');

                        $productImage = ProductImage::create([
                            'image' => $path,
                            'product_id' => $product->id,
                            'is_main' => $isMain,
                            'image_hash' => $hash,
                        ]);

                        if ($isMain) {
                            $this->setImageAsMain($product->id, $productImage->id);
                        }
                        $this->createTranslations($productImage->id, $imageData['translations'] ?? []);  
                    } 
                    // if ($isMain) {
                    //     $this->setImageAsMain($product->id, $exists->id);
                    // }

                }
            }
        }
    }

    protected function setImageAsMain(int $productId, int $imageId): void
    {
        ProductImage::where('product_id', $productId)->update(['is_main' => false]);

        ProductImage::where('id', $imageId)
            ->where('product_id', $productId)
            ->update(['is_main' => true]);
    }

    protected function createTranslations(int $imageId, array $translations): void
    {
        foreach ($translations as $locale => $data) {
            ProductImageTranslate::updateOrCreate(
                [
                    'product_image_id' => $imageId,
                    'locale' => $locale,
                ],
                [
                    'image_alt_text' => $data['image_alt_text'] ?? null,
                ]
            );
        }
    }
}
