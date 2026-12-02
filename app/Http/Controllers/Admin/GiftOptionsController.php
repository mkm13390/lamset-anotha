<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GiftOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GiftOptionsController extends Controller
{
    public function index(GiftOptions $giftOptions)
    {
        $data = $giftOptions->read();
        return view('admin.gift-options.index', [
            'cards' => $data['cards'],
            'phrases' => $data['phrases'],
        ]);
    }

    public function update(Request $request, GiftOptions $giftOptions)
    {
        $data = $request->validate([
            'cards' => ['nullable', 'array', 'max:30'],
            'cards.*.id' => ['nullable', 'integer'],
            'cards.*.name' => ['required', 'string', 'max:120'],
            'cards.*.image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cards.*.remove_image' => ['nullable', 'boolean'],
            'cards.*.status' => ['nullable', 'boolean'],
            'phrases' => ['nullable', 'array', 'max:60'],
            'phrases.*.id' => ['nullable', 'integer'],
            'phrases.*.text' => ['required', 'string', 'max:300'],
            'phrases.*.status' => ['nullable', 'boolean'],
        ]);

        $existingCards = collect($giftOptions->read()['cards'])->keyBy('id');
        $cards = [];
        foreach ($data['cards'] ?? [] as $index => $row) {
            $id = $row['id'] ?? (int) (microtime(true) * 1000) + $index;
            $image = $existingCards->get($row['id'] ?? null)['image'] ?? null;

            if ($request->boolean("cards.$index.remove_image")) {
                $image = null;
            }
            if ($request->hasFile("cards.$index.image_upload")) {
                $image = $request->file("cards.$index.image_upload")->store('gift-cards', 'public');
            }

            $cards[] = [
                'id' => $id,
                'name' => $row['name'],
                'image' => $image,
                'status' => $request->boolean("cards.$index.status"),
            ];
        }

        $phrases = [];
        foreach ($data['phrases'] ?? [] as $index => $row) {
            $phrases[] = [
                'id' => $row['id'] ?? (int) (microtime(true) * 1000) + $index + 10000,
                'text' => $row['text'],
                'status' => $request->boolean("phrases.$index.status"),
            ];
        }

        $giftOptions->save(['cards' => $cards, 'phrases' => $phrases]);

        return back()->with('success', 'تم حفظ خيارات الهدايا.');
    }
}
