<div class="form-check form-switch form-check-inline mx-2">
    <input class="form-check-input" type="checkbox" {{$val ? ($disabled_on_true ? 'checked disabled' : 'checked') : ''}} onchange="$('#{{$table_id . "_{$column}_{$row->id}"}}').submit()">
</div>
<form action="{{$change_route}}" method="post" class="d-none ajax-form" id="{{$table_id . "_{$column}_{$row->id}"}}"  data-events="{{$events}}"  data-error-events="{{$error_events}}"  data-table-id="{{$table_id}}">
    @csrf
</form>
