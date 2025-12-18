<a href="{{$type == 'external' ? $url : 'javascript:void(0);'}}" onclick="{{$type == 'internal' ? "getModalView(this)" : ''}}" data-url="{{$url}}"
        class="{{$classes ?? 'btn btn-sm btn-warning'}}">
    {{$text}}
</a>
