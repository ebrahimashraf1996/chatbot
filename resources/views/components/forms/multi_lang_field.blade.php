@if ($type == 'input')
    @foreach (Config('language') as $key => $lang)
        <div class="{{ $classes }}">
            <label for="{{ $id }}_{{ $key }}"
                class="form-label {{ $key == 'en' ? 'required' : '' }}">{{ $label }}
                {{ __('methods.' . "in $key") }}</label>
            <input type="text" class="form-control" id="{{ $id }}_{{ $key }}"
                name="{{ $column }}[{{ $key }}]"
                placeholder="{{ $label }} {{ __('methods.' . "in $key") }}"
                {{ $key == 'en' ? 'required' : '' }}
                value="{{ old($column . '.' . $key) ?? ($model ? $model->getTranslation($column, $key) : null) }}">
        </div>
    @endforeach
@else
    @foreach (Config('language') as $key => $lang)
        <div class="{{ $classes }}">
            <label for="{{ $id }}_{{ $key }}"
                class="form-label {{ $key == 'en' ? 'required' : '' }}">{{ $label }}
                {{ __('methods.' . "in $key") }}</label>
            <textarea name="{{ $column }}[{{ $key }}]" id="{{ $id }}_{{ $key }}"
                rows="5" class="form-control {{ $is_text_editor ? 'full-editor' : '' }}" {{ $key == 'en' ? 'required' : '' }}
                placeholder="{{ $label }} {{ __('methods.' . "in $key") }}">{{ old($column . '.' . $key) ?? ($model ? $model->getTranslation($column, $key) : null) }}</textarea>
        </div>
    @endforeach
@endif
