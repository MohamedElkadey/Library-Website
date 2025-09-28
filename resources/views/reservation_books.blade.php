@extends('layout')
@section('title' , 'Rerservation Items')
<style>
    .items-main{
        display: flex;
    }
    .card-img{
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
    width: 100px;
    padding: 5px 2px;
    align-items: center

    }
    .card-img img{
    max-width: 80px;
    object-fit:scale-down;
    padding-right: 5px 
}
</style>
@section('content')
    <h2>Reservaion Books</h2>
    <table class="table">
        <thead class="thead-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Book</th>
            <th scope="col">last return date</th>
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
                            <img src="/storage/{{$item->book->cover_url}}" alt="">
                            <h6>{{$item->book->title}}</h6>
                        </div>
                    </td>
                    <td><p>{{$item->due_at}}</p></td>

                </tr>
                @endforeach
            @endif
    </table>
    <a href="/reservation" type="button" class="btn btn-outline-info">Back</a>

@endsection