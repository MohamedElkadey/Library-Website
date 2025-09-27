@extends('layout')
<link rel="stylesheet" href="{{asset('css/formpage.css')}}">
<style>
    .container{
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>
@section("title", "Add Book")
@section('content')
    <h1>Add Book Page</h1>
    <form action="{{ url('/update-book', $book->id) }}"  method="POST">
        @csrf
        <div class="inputdiv">
            <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" placeholder=" " required>
            <label for="title">Title</label>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="inputdiv">
            <input list="authors" id="author-input" value="{{ old('author_name',$book->author->name) }}"  name="author_name" placeholder="" required>
            <label for="author">Author</label>
            <datalist id="authors">
                @foreach($authors as $author)
                    <option data-id="{{ $author->id }}" value="{{ $author->name }}">
                @endforeach
            </datalist>
            <input type="hidden" name="author_id" value="{{ old('author_id', $book->author_id) }}"  id="author-id">
            @error('author_id')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="inputdiv">
        <input type="number" name="published_year" id="year" min="1000" value="{{old('published_year',$book->published_year)}}" max="{{ date('Y') }}" placeholder="" required>
            <label for="year">published year</label>
            @error('published_year')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="inputdiv">
        <input type="number" name="total_copies" id="total_copies" value="{{old('total_copies',$book->total_copies)}}" min="1"  placeholder="" required>
            <label for="total_copies">total copies</label>
            @error('total_copies')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="inputdiv">
        <input type="number" name="available_copies" id="available_copies" value="{{old('available_copies', $book->available_copies)}}"   min="1"  placeholder="" required>
            <label for="available_copies">available copies</label>
            @error('available_copies')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="inputdiv">
        <input type="text" name="description" id="description" value="{{old('description',$book->description)}}"   placeholder="" required>
            <label for="description">description</label>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="inputdiv">
            <input list="categories-list" id="category-input" placeholder="">
            <label for="category-input">Category</label>
            <datalist id="categories-list">
                @foreach($categories as $category)
                    <option value="{{ $category->name }}" data-id="{{ $category->id }}"></option>
                @endforeach
            </datalist>
            <button type="button" onclick="addCategory()">Add</button>
        </div>

        <div id="hidden-categories">
            @foreach(old('categories_id', $book->categories->pluck('id')->toArray()) as $catId)
                <input type="hidden" name="categories_id[]"
                    value="{{ $catId }}" id="hidden-cat-{{ $catId }}">
            @endforeach
        </div>

        <table id="categories-table" border="1" style="margin-top:10px;">
            <thead>
                <tr><th>Category</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach(old('categories_id', $book->categories->pluck('id')->toArray()) as $catId)
                    @php
                        $cat = $categories->firstWhere('id', $catId);
                    @endphp
                    @if($cat)
                    <tr id="row-cat-{{ $cat->id }}">
                        <td>{{ $cat->name }}</td>
                        <td>
                            <button type="button" onclick="removeCategory({{ $cat->id }})">Remove</button>
                        </td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <br>
        <button class="btn btn-primary" type="submit">Save Book</button>
        <button class="btn btn-warning" type="reset" onclick="window.location.reload()">Reset</button>
        <a class="btn btn-danger" href="/control-books">Cancel</a>
    </form>

    <script>
    let hiddenContainer = document.getElementById('hidden-categories');
    let tableBody = document.querySelector('#categories-table tbody');

    function addCategory() {
        let input = document.getElementById('category-input');
        let value = input.value.trim();
        if (!value) return;

        // دور على option المطابق
        let option = [...document.querySelectorAll('#categories-list option')]
                        .find(opt => opt.value === value);
        if (!option) {
            alert('Select a valid category');
            return;
        }

        let id = option.dataset.id;

        // تأكد إنها مش مكررة
        if (document.getElementById('hidden-cat-' + id)) {
            alert('Category already added');
            input.value = '';
            return;
        }

        // أضف hidden input
        let hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'categories_id[]';
        hidden.value = id;
        hidden.id = 'hidden-cat-' + id;
        hiddenContainer.appendChild(hidden);

        // أضف row للجدول
        let tr = document.createElement('tr');
        tr.id = 'row-cat-' + id;
        tr.innerHTML = `<td>${value}</td>
                        <td><button type="button" onclick="removeCategory(${id})">Remove</button></td>`;
        tableBody.appendChild(tr);

        input.value = '';
    }

    function removeCategory(id) {
        // احذف hidden input
        let hidden = document.getElementById('hidden-cat-' + id);
        if (hidden) hidden.remove();

        // احذف row من الجدول
        let tr = document.getElementById('row-cat-' + id);
        if (tr) tr.remove();
    }
    </script>


        @if ($errors->any())
        <div style="background: #fdd; padding:10px; margin-top:20px;">
            <strong>Validation Errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
@endif

    </form> 
    <script>
 document.getElementById("author-input").addEventListener("input", function() {
    let value = this.value;
    let option = [...document.querySelectorAll("#authors option")]
        .find(opt => opt.value === value);

    if (option) {
        // لو الاسم مطابق
        document.getElementById("author-id").value = option.dataset.id;
    } else {
        // لو المستخدم كتب حاجة مش موجودة
        document.getElementById("author-id").value = "";
    }
});




</script>
@endsection
