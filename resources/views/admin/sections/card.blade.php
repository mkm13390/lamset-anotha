<article class="card" data-section-card>
<input type="hidden" data-field="id" name="cards[{{ $index }}][id]" value="{{ $card['id'] }}">
<div class="actions"><button type="button" class="drag" draggable="true" data-move="drag" aria-label="اسحب لترتيب القسم">☷ سحب</button><button type="button" data-move="up">أعلى ↑</button><button type="button" data-move="down">أسفل ↓</button><button type="button" data-move="delete">🗑 حذف</button></div>
<div class="fields">
<label>اسم القسم<input required maxlength="120" data-field="name" name="cards[{{ $index }}][name]" value="{{ $card['name'] }}"></label>
<label>الرابط<input required maxlength="500" dir="ltr" data-field="url" name="cards[{{ $index }}][url]" value="{{ $card['url'] }}"></label>
<label>الوصف<textarea maxlength="300" data-field="description" name="cards[{{ $index }}][description]">{{ $card['description'] ?? '' }}</textarea></label>
<label>حجم البطاقة<select data-field="size" name="cards[{{ $index }}][size]">@foreach(['small'=>'صغير','medium'=>'متوسط','large'=>'كبير'] as $value=>$label)<option value="{{ $value }}" @selected(($card['size'] ?? 'medium')===$value)>{{ $label }}</option>@endforeach</select></label>
<label>أيقونة (إيموجي) — تظهر بدل الصورة إذا تُركت الصورة فارغة<input maxlength="10" dir="ltr" data-field="icon" name="cards[{{ $index }}][icon]" value="{{ $card['icon'] ?? '' }}" placeholder="مثال: 👜"></label>
<label>صورة القسم (JPG / PNG / WebP، حتى 4 MB)<input type="file" accept="image/jpeg,image/png,image/webp" data-field="image_upload" name="cards[{{ $index }}][image_upload]"></label>
<label><input type="checkbox" style="width:auto" value="1" data-field="status" name="cards[{{ $index }}][status]" {{ ($card["status"] ?? true) ? "checked" : "" }}> تفعيل القسم</label>
<label><input type="checkbox" style="width:auto" value="1" data-field="remove_image" name="cards[{{ $index }}][remove_image]"> إزالة الصورة الحالية</label>
</div>
<img class="preview" @if(empty($card['image'])) hidden @else src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($card['image']) }}" @endif alt="معاينة صورة القسم">
</article>
