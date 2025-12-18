@if($multi_lang)
    @foreach (Config('language') as $key => $lang)
        <div class="{{ $classes }}">
            <label for="{{ $id }}_{{ $key }}"
                   class="form-label {{$is_required ? 'required' : ''}}">{{ $label }}
                {{ __('methods.' . "in $key") }}</label>

            <textarea name="{{ $name }}[{{ $key }}]" id="{{ $id }}_{{ $key }}"
                      rows="5" class="form-control {{ $is_text_editor ? 'full-editor' : '' }}" {{$is_required ? 'required' : ''}}
                      placeholder="{{ $label }} {{ __('methods.' . "in $key") }}">{{ setting($name, $key) ?? null }}</textarea>
        </div>
    @endforeach

@else
    <div class="{{$classes}}">
        <label for="{{$id}}"
               class="form-label {{$is_required ? 'required' : ''}}">{{$label}}</label>

        <textarea name="{{ $name }}[en]" id="{{ $id }}"
                  rows="5" class="form-control {{ $is_text_editor ? 'full-editor' : '' }}" {{$is_required ? 'required' : ''}}
                  placeholder="{{ $label }}">{{ setting($name, 'en') ?? null }}</textarea>
    </div>
@endif

