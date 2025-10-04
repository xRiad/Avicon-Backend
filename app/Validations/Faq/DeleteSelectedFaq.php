<?php

namespace App\Validations\Faq;

use Illuminate\Http\Request;

class DeleteSelectedFaq
{
    public static function validate(Request $request)
    {
        return $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:faqs,id',
        ]);
    }
}
