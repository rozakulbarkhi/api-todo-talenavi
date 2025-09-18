<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Assignee</th>
            <th>Due Date</th>
            <th>Time Tracked</th>
            <th>Status</th>
            <th>Priority</th>
        </tr>
    </thead>
    <tbody>
        @foreach($todos as $todo)
        <tr>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->assignee ?? 'N/A' }}</td>
            <td>{{ $todo->due_date->format('Y-m-d') }}</td>
            <td>{{ number_format($todo->time_tracked, 2) }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $todo->status->value)) }}</td>
            <td>{{ ucfirst($todo->priority->value) }}</td>
        </tr>
        @endforeach

        <tr>
            <td><strong>Total Todos:</strong></td>
            <td><strong>{{ $totalCount }}</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td><strong>Total Time Tracked:</strong></td>
            <td><strong>{{ number_format($totalTimeTracked, 2) }}</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>
