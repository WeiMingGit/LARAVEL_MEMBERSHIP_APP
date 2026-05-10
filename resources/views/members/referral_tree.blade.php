@if(count($tree) > 0)
<ul>
    @foreach($tree as $item)
    <li>
        <strong>Level {{ $item['level'] }}:</strong> {{ $item['member']->first_name }} {{ $item['member']->last_name }} ({{ $item['member']->referral_code }})
        @include('members.referral_tree', ['tree' => $item['children'], 'currentLevel' => $item['level'] + 1])
    </li>
    @endforeach
</ul>
@endif