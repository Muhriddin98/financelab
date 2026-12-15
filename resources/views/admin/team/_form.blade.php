@csrf
<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>Ism familiya</label>
            <input type="text" name="name" value="{{ old('name', $member->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="150">
            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label>Mutaxassislik / lavozim</label>
            <input type="text" name="role" value="{{ old('role', $member->role ?? '') }}" class="form-control" maxlength="150" placeholder="Financial & Investment Advisor">
        </div>
        <div class="form-group">
            <label>Tavsif (founder bio yoki advisor tajribasi)</label>
            <textarea name="description" rows="5" class="form-control" maxlength="5000">{{ old('description', $member->description ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Rasm (portret)</label>
            @if(!empty($member->photo_url))
                <div class="mb-2"><img src="{{ $member->photo_url }}" alt="" style="max-width:100%;max-height:160px;border-radius:6px;"></div>
            @endif
            <input type="file" name="photo" class="form-control-file @error('photo') is-invalid @enderror" accept="image/*">
            @error('photo')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
            <small class="form-text text-muted">jpg/png/webp, max 5MB. Rasm yuklanmasa avatar ko‘rsatiladi.</small>
        </div>
        <div class="form-group">
            <label>Turi</label>
            <select name="type" class="form-control">
                @foreach(\App\Http\Controllers\Admin\TeamController::TYPES as $key => $label)
                <option value="{{ $key }}" {{ old('type', $member->type ?? 'advisor') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <small class="form-text text-muted">Founder — About sahifasidagi yuqori blok; Advisor — jamoa kartasi; Emerging talent — «Emerging talent» bloki kartalari.</small>
        </div>
        <div class="form-group">
            <label>Til prefiksi</label>
            <select name="locale" class="form-control">
                @foreach(['en' => 'EN', 'ru' => 'RU', 'uz' => 'UZ'] as $key => $label)
                <option value="{{ $key }}" {{ old('locale', $member->locale ?? 'en') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Tartib</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="form-control" min="0">
        </div>
        <div class="form-check">
            <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" {{ old('is_published', $member->is_published ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="pub">Nashr qilish</label>
        </div>
    </div>
</div>
<button class="btn btn-primary">Saqlash</button>
<a href="{{ route('admin.team.index') }}" class="btn btn-default">Bekor qilish</a>
