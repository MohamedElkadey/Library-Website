@extends('layout')
@section("title", "Book Control")
@section('content')
<link rel="stylesheet" href="{{ asset('css/control.css') }}">
    <h1>Book Control Page</h1>
    <a class="btn btn-primary" href="/add-book">Add Book</a>
    <br>
    <br>
    <form action="/control-books" method="GET">
        @csrf
        <div >
            <div class="filterdiv" >
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Title" >
                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="filterdiv" >
                <input type="text" name="author" value="{{ old('author') }}" placeholder="Author" >
                @error('author')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
           <div class="filterdiv" >
                <input type="text" name="category" value="{{ old('category') }}" placeholder="Category" >
                @error('category')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="filterdiv" >
                <input type="number" min=1000 name="year" value="{{ old('year') }}" placeholder="Year" >
                @error('year')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="radio-group">
            <input type="radio" id="asc" name="sort" value="asc" {{ old('sort') == 'asc' ? 'checked' : '' }} >
            <label for="asc">Ascending</label>
            <input type="radio" id="desc" name="sort" value="desc" {{ old('sort') == 'desc' ? 'checked' : '' }} >
            <label for="desc">Descending</label>
            @error('sort')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="radio-group" >
            <input type="radio" id="title" name="by" value="title" {{ old('by') == 'title' ? 'checked' : '' }} >
            <label for="title">By Title</label>
            <input type="radio" id="author" name="by" value="author" {{ old('by') == 'author' ? 'checked' : '' }} >
            <label for="author">By Author</label>
            <input type="radio" id="year" name="by" value="year" {{ old('by') == 'year' ? 'checked' : '' }} >
            <label for="year">By Year</label>
            <input type="radio" id="total" name="by" value="total" {{ old('by') == 'total' ? 'checked' : '' }} >
            <label for="total">By Total</label>
            <input type="radio" id="available" name="by" value="available" {{ old('by') == 'available' ? 'checked' : '' }} >
            <label for="available">By Available</label>
            <input type="radio" id="update" name="by" value="update" {{ old('by') == 'update' ? 'checked' : '' }} >
            <label for="update">By Update date</label>
            @error('by')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Filter</button>
        <a class="btn btn-secondary" href="/control-books">Clear</a>
    </form>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">title</th>
            <th scope="col">total</th>
            <th scope="col">available</th>
            <th scope="col">author</th>
            <th scope="col">categories</th>
            <th scope="col">published_year</th>
            <th scope="col">img</th>

            <th scope="col">actions</th>
        </tr>
    </thead>
    <tbody>
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ @endphp

        @php $i = 1; @endphp
        @foreach ($books as $book)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{$book->title}}</td>
                <td>{{$book->total_copies}}</td>
                <td>{{$book->available_copies}}</td>
                <td>{{$book->author->name}}</td>
                <td>
                    @foreach ($book->categories as $category)
                        {{ $category->name }}{{ !$loop->last ? ',' : '' }}
                    @endforeach
                </td>
                <td>{{$book->published_year}}</td>
                <td><img src="storage/{{$book->cover_url}}" alt="" style="width: 50px"></td>
                <td>
                <form action="{{ url('/control-books/' . $book->id) }}"  method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-danger">Delete</button>
                </form>
                <form action="{{ url('/update-book/' . $book->id) }}"  method="GET" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning">Update</button>
                </form>
                
                <a class="btn btn-info" href="">View</a>
                </td>
                
                
        @endforeach
    </tbody>
    </table>
    {{ $books->appends(request()->query())->links('pagination::bootstrap-5')->withClass('pagination-sm') }}

    {{-- {{ $books->appends(request()->query())->links() }} --}}

@endsection