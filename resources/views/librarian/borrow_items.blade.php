@extends('layout')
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
</style>
@section('content')
<table class="table">
        <thead class="thead-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Book</th>
            <th scope="col">last return date</th>
            <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @php $i= 0; @endphp
            @if ($items != null)
                @foreach  ($items as $item)
                <tr>
                    <th scope="row">{{++$i}}</th>
                    <td>
                        <div class="card-img" > 
                            <img src="/storage/{{$item->cart_item->book->cover_url}}" alt="">
                            <h6>{{$item->cart_item->book->title}}</h6>
                        </div>
                    </td>
                    <td><p>{{$item->cart_item->due_at}}</p></td>
                    <td>
                        <form action="{{ url('/borrow/' . $item->id) }}"  method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @endif
    </table>
    @php
        $re = null;
        if ($items && $items->first())
            $re = $items->first()->reservation->id
    @endphp
    <form action="{{ $re === null ? '#' : url('/borrow/' . $re) }}" method="post">
        @csrf
        @method('PUT')
        <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-primary">Borrow</button>
    </form>
    <a href="/reservation" type="button" class="btn btn-outline-info">Back</a>


@endsection