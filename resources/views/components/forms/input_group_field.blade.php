<div class="{{$classes}}">
    <label for="{{$id}}"
           class="form-label {{$is_required ? 'required' : ''}} {{$is_label_hidden ? 'd-none' : ''}}">{{$label}}</label>

    <div class="input-group mb-0">
        <input type="{{$input_type}}" name="{{$column}}" id="{{$id}}" class="form-control"
               {{$is_required ? 'required' : ''}} placeholder="{{$label}}" onchange="{{$input_events}}"
               value="{{ old( $column ) ?? ($model ? $model->$column : null)}}">


        <a class="input-group-text btn btn-sm btn-info fs-7 d-flex px-2 py-1"
           onclick="{{$action_events}}" href="javascript:void(0);">
            {{$action_name}}
        </a>
    </div>

</div>
