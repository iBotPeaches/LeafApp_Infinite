<table class="table table-striped table-narrow">
    <thead>
    <tr>
        <th>{{ $title }}</th>
        <th>Weight</th>
        @if (!empty($diffs))
            <th>Change</th>
        @endif
    </tr>
    </thead>
    <tbody>
        @foreach($items as $name => $value)
            <tr>
                <td>{{ $name }}</td>
                <td>{{ number_format($value) }}%</td>
                @if (!empty($diffs))
                    <td>
                        @if (isset($diffs[$name]))
                            @if ($diffs[$name]['type'] === 'added')
                                <span class="tag is-success tag-soft">Added</span>
                            @elseif ($diffs[$name]['type'] === 'changed')
                                @if ($diffs[$name]['diff'] > 0)
                                    <span class="tag is-success tag-soft">+{{ number_format($diffs[$name]['diff'], 1) }}%</span>
                                @else
                                    <span class="tag is-danger tag-soft">{{ number_format($diffs[$name]['diff'], 1) }}%</span>
                                @endif
                            @endif
                        @endif
                    </td>
                @endif
            </tr>
        @endforeach
        @if (!empty($diffs))
            @foreach($diffs as $name => $diff)
                @if ($diff['type'] === 'removed')
                    <tr>
                        <td class="text-grey-light">{{ $name }}</td>
                        <td class="text-grey-light">-</td>
                        <td><span class="tag is-danger tag-soft">Removed</span></td>
                    </tr>
                @endif
            @endforeach
        @endif
    </tbody>
</table>
