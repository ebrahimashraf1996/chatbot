
@if($multi_lang)
    @foreach (Config('language') as $key => $lang)
        <div class="{{ $classes }}">
            <label for="{{ $id }}_{{ $key }}"
                   class="form-label {{$is_required ? 'required' : ''}}">{{ $label }}
                {{ __('methods.' . "in $key") }}</label>
            <input type="text" class="form-control" id="{{ $id }}_{{ $key }}"
                   name="{{ $name }}[{{ $key }}]"
                   placeholder="{{ $label }} {{ __('methods.' . "in $key") }}"
                   {{$is_required ? 'required' : ''}}
                   value="{{ setting($name, $key) ? ($input_type == 'date' ? \Carbon\Carbon::parse(setting($name, $key))->format('Y-m-d') : setting($name, $key)) : null}}">
        </div>
    @endforeach

@else
<div class="{{$classes}}">
    <label for="{{$id}}"
           class="form-label {{$is_required ? 'required' : ''}}">{{$label}}</label>
    <input type="{{$input_type}}" name="{{$name}}[en]" id="{{$id}}" class="form-control " onchange="{{$input_events}}"
           {{$is_required ? 'required' : ''}} placeholder="{{$label}}"
           value="{{ setting($name, 'en') ? ($input_type == 'date' ? \Carbon\Carbon::parse(setting($name, 'en'))->format('Y-m-d') : setting($name, 'en')) : null}}">
</div>
@endif
