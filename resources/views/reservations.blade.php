@extends('layout')
@section('title' ,'reservaions')

{{-- 
    get all reservations ordered by updated_by -> latest and actvive
        with reservaion code
    onclick page to display all books in this reservation 

    reservations 
--}}
<style>
    tr{
        cursor: pointer;
    }
</style>
@section('content')
    <h2>Reservations</h2>
    <table class="table">
        <thead class="thead-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Reservation Code</th>
            <th scope="col">at</th>
            <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $i= 0; @endphp
            @if ($reservations != null)
                @foreach  ($reservations as $reservation)
                    <tr 
                        onclick="window.location.href='{{ url('/reservation/items/' . $reservation->id) }}'"
                        class="{{ $reservation->status == 'active' 
                                    ? 'table-success' 
                                    : ($reservation->status == 'completed' 
                                        ? 'table-info' 
                                        : 'table-danger') }}"
                        >

                        <th scope="row">{{++$i}}</th>
                        <td> <p>{{$reservation->reservation_code}}</p> </td>
                        <td><p>{{$reservation->updated_at}}</p></td>
                        <td><p>{{$reservation->status}}</p></td>
                    </tr>
                @endforeach
            @endif
    </table>

@endsection
