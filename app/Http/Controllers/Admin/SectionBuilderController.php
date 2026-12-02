<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\StoreSections;
use Illuminate\Http\Request;

class SectionBuilderController extends Controller
{
    public function index(StoreSections $sections)
    {
        return view('admin.sections.index', ['settings' => $sections->read()]);
    }

    public function update(Request $request, StoreSections $sections)
    {
        $data = $request->validate([
            'layout' => ['required', 'in:grid,vertical,mixed,horizontal'],
            'cards' => ['nullable', 'array', 'max:30'],
            'cards.*.id' => ['required', 'string', 'max:80', 'distinct', 'regex:/^[A-Za-z0-9_-]+$/'],
            'cards.*.name' => ['required', 'string', 'max:120'],
            'cards.*.description' => ['nullable', 'string', 'max:300'],
            'cards.*.icon' => ['nullable', 'string', 'max:10'],
            'cards.*.url' => ['required', 'string', 'max:500', function ($attribute, $value, $fail) {
                if (preg_match('/[\x00-\x20\x7f\\\\]/', $value) || !(preg_match('~^/(?!/)~', $value) || (filter_var($value, FILTER_VALIDATE_URL) && parse_url($value, PHP_URL_SCHEME) === 'https'))) {
                    $fail('استخدمي رابطًا داخليًا يبدأ بـ / أو رابط HTTPS صحيحًا.');
                }
            }],
            'cards.*.size' => ['required', 'in:small,medium,large'],
            'cards.*.image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
            'cards.*.remove_image' => ['nullable', 'boolean'],
            'cards.*.status' => ['nullable', 'boolean'],
        ]);
        $existing = collect($sections->read()['cards'])->keyBy('id');
        $cards = [];
        foreach ($data['cards'] ?? [] as $index => $card) {
            $image = $existing->get($card['id'])['image'] ?? null;
            if ($request->boolean("cards.$index.remove_image")) $image = null;
            if ($request->hasFile("cards.$index.image_upload")) {
                $image = $request->file("cards.$index.image_upload")->store('store-sections', 'public');
            }
            $cards[] = [
                'id' => $card['id'], 'name' => $card['name'],
                'description' => $card['description'] ?? '', 'icon' => $card['icon'] ?? '', 'url' => $card['url'],
                'size' => $card['size'], 'image' => $image, 'status' => $request->boolean("cards.$index.status"),
            ];
        }
        $sections->save(['layout' => $data['layout'], 'cards' => $cards]);
        return back()->with('success', 'تم حفظ ترتيب الأقسام وتصميمها.');
    }
}
