<ul>
    @foreach($items as $item)
        <li><a href="{{ \App\Support\GorodJournal::menuUrl($item['url']) }}">{{ $item['label'] }}</a>
            @if(!empty($item['children']))
                <ul>
                    @foreach($item['children'] as $child)
                        <li><a href="{{ \App\Support\GorodJournal::menuUrl($child['url']) }}">{{ $child['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
