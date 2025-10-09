@extends('layout')
@section('title' , 'Cart')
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
    <h2>Cart</h2>
    <table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Book</th>
      <th scope="col">last return date</th>
      <th scope="col">delete</th>
    </tr>
  </thead>
  <tbody>
    @php $i= 0 @endphp
    
        @foreach  ($items as $item)
        <tr>
            <th scope="row">{{++$i}}</th>
            <td>
                <div class="card-img" onclick="window.location.href= '{{url('/view/'. $item->book->id)}}'"> 
                    <img src="/storage/{{$item->book->cover_url}}" alt="">
                    <h6>{{$item->book->title}}</h6>
                </div>
            </td>
            <td><p>{{$item->due_at}}</p></td>
            <form action="{{ url('/cart/' . $item->id) }}"  method="POST">
                @csrf
                @method('DELETE');
                <td><button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-danger">X</button></td>
            </form>
        </tr>
        @endforeach
        
    </table>
    @if ($items && $items->count() > 0)
    <form action="{{url('/reservation/'. $items[0]->cart_id)}}" method="post">
        @csrf
        <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-info">Reservaion</button>
    </form>
    @endif
    
        @error('reservation')
            <p class="error">{{ $message }}</p>
        @enderror
        
    </table>
    
    
@endsection