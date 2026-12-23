<label>
    日付
    <input type="date" name="performed_on" value="{{ old('performed_on', ($workout?->performed_on ?? today())->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" required @error('performed_on') aria-invalid="true" @enderror>
    @error('performed_on')
        <small>{{ $message }}</small>
    @enderror
</label>

<label>
    メモ
    <input type="text" name="memo" value="{{ old('memo', $workout?->memo) }}" maxlength="255" @error('memo') aria-invalid="true" @enderror>
    @error('memo')
        <small>{{ $message }}</small>
    @enderror
</label>
