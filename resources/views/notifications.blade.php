@extends('layout')

@section('title', 'Notifications')

<meta name="csrf-token" content="{{ csrf_token() }}">

@section('content')
<div class="container mt-4">
    <h3>Your Notifications</h3>
    <table class="table">
        <thead class="thead-dark">
            <tr>
                <th scope="col">Type</th>
                <th scope="col">Message</th>
                <th scope="col">Date</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notifications as $notification)
                @php
                    $typeLabel = [
                        'book_available' => 'Book Available',
                        'due_soon' => 'Missed Return Deadline',
                        'fine_pending' => 'Pending Fine',
                    ][$notification->type] ?? $notification->type;

                    $bgColor = match($notification->type) {
                        'book_available' => '#d4edda', // green
                        'due_soon' => '#fff3cd',       // yellow
                        'fine_pending' => '#f8d7da',   // red
                        default => '#e2e3e5'
                    };

                    $rowStyle = $notification->is_read
                        ? 'background:#f1f1f1;opacity:0.6;'
                        : "background:$bgColor;";
                @endphp

                <tr data-id="{{ $notification->id }}" style="{{ $rowStyle }}">
                    <td>{{ $typeLabel }}</td>
                    <td>{{ $notification->message }}</td>
                    <td>{{ $notification->created_at->diffForHumans() }}</td>
                    <td>
                        @if(!$notification->is_read)
                            <button class="btn btn-sm btn-primary mark-read">Mark as Read</button>
                        @else
                            <span class="text-muted">Read</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No notifications found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
document.querySelectorAll('.mark-read').forEach(button => {
    button.addEventListener('click', async () => {
        const row = button.closest('tr');
        const id = row.dataset.id;

        const response = await fetch(`/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            row.style.background = '#f1f1f1';
            row.style.opacity = '0.6';
            button.remove();
            const td = row.querySelector('td:last-child');
            td.innerHTML = '<span class="text-muted">Read</span>';
        }
    });
});
</script>
@endsection
