<div class="{{$classes}}">
    <label for="{{$id}}"
           class="form-label {{$is_required ? 'required' : ''}}">{{$label}}</label>
    <textarea name="{{$column}}" id="{{$id}}" rows="3" class="form-control" {{$is_required ? 'required' : ''}}
              placeholder="{{$label}}">{{ old( $column ) ?? ($model ? $model->$column : null)}}</textarea>
</div>
