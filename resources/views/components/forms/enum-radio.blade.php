<div class="enum-radio-div {{$classes}}">
    <input type="radio" name="{{$name}}" id="{{$case->value}}_{{$name}}" value="{{$case->value}}" class="enum-radio check_enum_radio_{{$case->getColor()}} " {{$checked ? 'checked' : ''}} onchange="{{$event}}">
    <label for="{{$case->value}}_{{$name}}" class="ratio-enum-label btn btn-sm w-100" >{{$case->getLabel()}}</label>
</div>
