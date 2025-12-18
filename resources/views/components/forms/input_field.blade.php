<div class="{{$classes}}">
    <label for="{{$id}}"
           class="form-label {{$is_required ? 'required' : ''}}">{{$label}}</label>
    <input type="{{$input_type}}" name="{{$column}}" id="{{$id}}" class="form-control " onchange="{{$input_events}}"
              {{$is_required ? 'required' : ''}} placeholder="{{$label}}"
           value="{{ old( $column ) ?? ($model ? ($input_type == 'date' ? $model->$column->format('Y-m-d') : $model->$column) : null)}}">
</div>
