<div class="{{$classes}}">
    <label for="{{$id}}"
           class="form-label {{$is_required ? 'required' : ''}}">{{$label}}</label>
    <input type="number" name="{{$column}}" id="{{$id}}" class="form-control" onchange="{{$input_events}}"
           {{$is_required ? 'required' : ''}} placeholder="{{$label}}" step="{{$step}}" {{$min ? "min='{$min}'" : null}}
           {{$max ? "max='{$max}'" : null}}
           value="{{ old( $column ) ?? ($model ? $model->$column : null)}}">
</div>
