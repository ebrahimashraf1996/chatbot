<div class="{{$classes}}" id="{{$id}}_div">
    <label for="{{$id}}" class="form-label {{$is_required ? 'required' : ''}} {{$is_label_hidden ? 'd-none' : ''}}">
        {{$label}}
    </label>
    <select name="{{$column}}" id="{{$id}}"
            {{$is_multiple ? 'multiple' : ''}} {{$is_required ? 'required' : ''}} {{$is_disabled ? 'disabled' : ''}} onchange="{{$events}}">
        <option value="">{{$label}}</option>
        @if(isset($collection) && count($collection) > 0)
            @foreach($collection as $item)
                <option
                    value="{{$item->id}}" {{($is_multiple ? (in_array($item->id, $value)) : ($value == $item->id)) ? 'selected' : ''}}>
                    {{$item->name}}
                </option>
            @endforeach
        @endif
    </select>
</div>
