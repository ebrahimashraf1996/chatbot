@if(isset($items) && count($items) > 0)
    @foreach($items as $item)
        <option value="{{$item->id}}">
            {{$item->name}}
        </option>
    @endforeach
@endif
