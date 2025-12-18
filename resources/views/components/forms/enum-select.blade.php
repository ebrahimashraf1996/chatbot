@if($view_type == 'select')
    <div class="{{$div_classes}}">
        <label for="{{$case_classes}}" class="form-label mb-1">
            {{$label}}
        </label>
        <select name="{{$name}}" id="{{$case_classes}}" onchange="{{$event}}">
            @foreach ($cases as $key => $case)
                    <option
                        value="{{$case->value}}" {{ $val == $case->value ? 'selected' : ''}}>
                        {{$case->getLabel()}}
                    </option>
                @endforeach
        </select>
    </div>
@elseif($view_type == 'btns')
    <div class="{{$div_classes}}">
        <p class="form-label {{$is_required ? 'required' : ''}}">
            {{$label}}
        </p>

        @foreach ($cases as $key => $case)
            {{ generateEnumBtn($name, $case, ($val ? ($val == $case->value) : ($key == 0)) ? true : false, $event, $case_classes) }}
        @endforeach
    </div>
@endif
