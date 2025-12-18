@if($open_external)
    <a href="{{$url}}" target="_blank">
        <img src="{{$url}}" alt="" class="rounded {{$classes}}">
    </a>
@else
    <img src="{{$url}}" alt="" class="rounded {{$classes}}">
@endif
