@extends('layout')
@section("title", "Categories Control")
@section('content')

<link rel="stylesheet" href="{{ asset('css/control.css') }}">

    <h1>Category Control Page</h1>
    <a class="btn btn-primary" href="/add-category">Add Categories</a>
    <br>
    <br>
    <form action="/control-category" method="GET">
        @csrf
        <div >
            <div class="filterdiv" >
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" >
                @error('name')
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
        <a class="btn btn-secondary" href="/control-category">Clear</a>
    </form>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">actions</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @foreach ($categories as $category)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{$category->name}}</td>
                <td>
                    <form action="{{ url('/control-category/' . $category->id) }}"  method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Are You Sure?')" type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <form action="{{ url('/update-category/' . $category->id) }}"  method="GET" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning">Update</button>
                    </form>
                    
                </td>
                
                
        @endforeach
    </tbody>
    </table>
    {{ $categories->appends(request()->query())->links('pagination::bootstrap-5')->withClass('pagination-sm') }}
    
    {{-- {{ $categories->appends(request()->query())->links() }} --}}

@endsection