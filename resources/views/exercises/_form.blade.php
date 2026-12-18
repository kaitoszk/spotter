<label>
    種目名
    <input type="text" name="name" value="{{ old('name', $exercise?->name) }}" maxlength="50" required>
    @error('name')
        <small>{{ $message }}</small>
    @enderror
</label>

<label>
    部位
    <select name="body_part" required>
        <option value="">選択してください</option>
        @foreach ($bodyParts as $bodyPart)
            <option value="{{ $bodyPart->value }}" @selected(old('body_part', $exercise?->body_part?->value) === $bodyPart->value)>{{ $bodyPart->label() }}</option>
        @endforeach
    </select>
    @error('body_part')
        <small>{{ $message }}</small>
    @enderror
</label>
