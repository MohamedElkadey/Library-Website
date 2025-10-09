@extends('layout')
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('title' , 'Borrow')
<style>
    /* .items-main{
        display: flex;
    } */
    .card-img{
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
    width: 100px;
    padding: 5px 2px;
    cursor: pointer;
    align-items: center
    }
    .card-img img{
    max-width: 80px;
    object-fit:scale-down;
    padding-right: 5px 
    }
    .radio-group {
        margin: 10px 0;
    }
    .radio-group input[type="radio"] {
        margin-right: 5px;
    }
    .radio-group label {
        margin-right: 15px;
    }
</style>
@section('content')
<table class="table">
        <thead class="thead-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Book</th>
            <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 0; @endphp
            @if ($borrows && $borrows->count())
                @foreach ($borrows as $borrow)
                    <tr>
                        <th scope="row">{{ ++$i }}</th>
                        <td>
                            <div class="card-img">
                                <img src="/storage/{{ $borrow->reservation_item->cart_item->book->cover_url }}" alt="" width="70">
                                <h6>{{ $borrow->reservation_item->cart_item->book->title }}</h6>
                            </div>
                        </td>
                        <td>
                            <form style="display:inline;">
                                @csrf
                                <div class="radio-group">
                                    <input type="radio" id="good_{{ $borrow->id }}" name="status_{{ $borrow->id }}" value="return" required>
                                    <label for="good_{{ $borrow->id }}">Return</label>

                                    <input type="radio" id="damaged_{{ $borrow->id }}" name="status_{{ $borrow->id }}" value="damaged">
                                    <label for="damaged_{{ $borrow->id }}">Damaged</label>

                                    <input type="radio" id="lost_{{ $borrow->id }}" name="status_{{ $borrow->id }}" value="lost">
                                    <label for="lost_{{ $borrow->id }}">Lost</label>

                                    @error('status')
                                        <p class="error text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-success pass-btn"
                                data-id="{{$borrow->id}}"
                                >Ok</button>
                                <button type="reset" class="btn btn-info">Reset</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" class="text-center">No borrowed books found</td>
                </tr>
            @endif
        </tbody>
        </table>
<script>
document.querySelectorAll('.pass-btn').forEach(button => {
    button.addEventListener('click', async function (e) {
        e.preventDefault(); // prevent page reload
        const id = button.dataset.id;
        const selected = document.querySelector(`input[name="status_${id}"]:checked`);
        if (!selected) {
            alert('Please select a status');
            return;
        }

        const status = selected.value;

        try {
            const response = await fetch(`/borrow/return/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status })
            });

            const data = await response.json();

            if (response.ok) {
                alert(data.message);
                // optional: remove row or reload
                location.reload();
            } else {
                alert(data.message || 'Error returning book');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Something went wrong');
        }
    });
});
</script>


@endsection