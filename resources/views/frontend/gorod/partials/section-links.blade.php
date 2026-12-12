<ul>
    @foreach($items as $item)
        <li><a href="{{ url($item['url']) }}">{{ $item['label'] }}</a>
            @if(!empty($item['children']))
                <ul>
                    @foreach($item['children'] as $child)
                        <li><a href="{{ url($child['url']) }}">{{ $child['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
