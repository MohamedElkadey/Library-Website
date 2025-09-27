@extends('layout')
@section("title", "Author Control")
@section('content')
<link rel="stylesheet" href="{{ asset('css/control.css') }}">

    <h1>Author Control Page</h1>
    <a class="btn btn-primary" href="/add-author">Add Author</a>
    <br>
    <br>
    <form action="/control-authors" method="GET">
        @csrf
        <div >
            <div class="filterdiv" >
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" >
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="filterdiv" >
                <input type="text" name="bio" value="{{ old('bio') }}" placeholder="Bio" >
                @error('bio')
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
            <input type="radio" id="name" name="by" value="name" {{ old('by') == 'name' ? 'checked' : '' }} >
            <label for="name">By Name</label>
            
            <input type="radio" id="create" name="by" value="create" {{ old('by') == 'create' ? 'checked' : '' }} >
            <label for="create">By Creation date</label>
            <input type="radio" id="update" name="by" value="update" {{ old('by') == 'update' ? 'checked' : '' }} >
            <label for="update">By Update date</label>
            @error('by')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Filter</button>
        <a class="btn btn-secondary" href="/control-authors">Clear</a>
    </form>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Bio</th>
            <th scope="col">actions</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @foreach ($authors as $author)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{$author->name}}</td>
                <td>{{$author->bio}}</td>
                <td>
                    <form action="{{ url('/control-authors/' . $author->id) }}"  method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <form action="{{ url('/update-author/' . $author->id) }}"  method="GET" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning">Update</button>
                    </form>
                    
                </td>
                
                
        @endforeach
    </tbody>
    </table>
    {{ $authors->appends(request()->query())->links('pagination::bootstrap-5')->withClass('pagination-sm') }}
    
    {{-- {{ $authors->appends(request()->query())->links() }} --}}

@endsection