<label>
    種目
    <select name="exercise_id" required @error('exercise_id') aria-invalid="true" @enderror>
        <option value="">選択してください</option>
        @foreach ($bodyParts as $bodyPart)
            @if ($exercisesByBodyPart->has($bodyPart->value))
                <optgroup label="{{ $bodyPart->label() }}">
                    @foreach ($exercisesByBodyPart[$bodyPart->value] as $exercise)
                        <option value="{{ $exercise->id }}" @selected((string) old('exercise_id', $set?->exercise_id) === (string) $exercise->id)>{{ $exercise->name }}</option>
                    @endforeach
                </optgroup>
            @endif
        @endforeach
    </select>
    @error('exercise_id')
        <small>{{ $message }}</small>
    @enderror
</label>

<label>
    重量（kg・自重は0）
    <input type="number" name="weight_kg" value="{{ old('weight_kg', $set?->weight_kg) }}" step="0.01" min="0" max="999.99" required @error('weight_kg') aria-invalid="true" @enderror>
    @error('weight_kg')
        <small>{{ $message }}</small>
    @enderror
</label>

<label>
    回数
    <input type="number" name="reps" value="{{ old('reps', $set?->reps) }}" step="1" min="1" max="999" required @error('reps') aria-invalid="true" @enderror>
    @error('reps')
        <small>{{ $message }}</small>
    @enderror
</label>
