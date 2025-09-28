<style>

.card-container{
    display: flex;
    justify-content: space-evenly;
    flex-wrap: wrap;
    flex-direction: row;
    gap: 20px 10px;
}

.card-container .Bookcard{
    width: 230px;
    max-height: 380px;
    min-width: 230px;
    background-color: rgb(240 240 240);
    box-shadow: 2px 3px 13px 3px #8888888f;
    border-radius: 6px;
    overflow: hidden;
    display: flex;
    cursor: pointer;
    flex-direction: column;
}
.Bookcard h5{
  font-size: 1.1rem;
}
.Bookcard .card-img{
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    align-content: space-around;
    justify-content: space-around;
    height: 78%;
    padding: 5px 2px;
}

.Bookcard .card-img img{
    height: 100%;
    object-fit:scale-down;
}

.book-body{
    height: 22%;
    display: -webkit-box;
    -webkit-line-clamp: 3; /* عدد السطور */
    -webkit-box-orient: vertical;
    overflow: hidden;
    padding: 4px;
}
.bookcontain{
  margin: 5px;
  background-color: #eaf5ff;
  padding: 15px;
}
h3{
  padding: 10px;
}
.control{
    display: grid;
    justify-content: end;
    padding-right: 15px
}

</style>
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ @endphp
<div class="bookcontain">
  <h3>{{$title}}</h3>
    <div class="card-container">
      @foreach ($books as $book)
        <div class="Bookcard"  onclick="window.location.href='{{ url('/view/' . $book->id) }}'" >
            <div class="card-img">
                <img src="/storage/{{$book->cover_url}}" alt="Card image cap">
            </div>
        <div class="book-body">
          <h5 >{{$book->title}}</h5>
        </div>
      </div>
      @endforeach
    </div>
    <br>
    <div class="control">
        @if ($pigrate)
        {{$books->appends(request()->query())->links('pagination::bootstrap-5')->withClass('pagination-sm')}}    
        @else
        <a href="/books" class="btn btn-primary">More</a>
        
        @endif
    </div>
</div>