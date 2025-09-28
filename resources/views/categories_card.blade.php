<style>
.categories-container{
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    flex-direction: row;
    align-content: space-between;
    justify-content: space-between;
}
.category{
    display: inline-block;
    text-align: center;
    border: 1px solid silver;
    background-color: rgb(224, 224, 224);
    padding: 4px 8px;
    margin-right: 5px;
    cursor: pointer;
}
.category p{
    margin: 0px; 
}
.category-container{
  margin: 5px;
  background-color: #eaf5ff;
  padding: 15px
}
.category-container h3{
    padding: 5px;
}
</style>
<div class="category-container">
    <h3>{{$title}}</h3>
    <div class="categories-container">
        @foreach ($categories as $category)
    
            <div class="category" onclick="window.location.href= @if($text == 'author')
                '{{url('/author/' . $category->id)}}'
            @else
                '{{url('/search/category/' . $category->id)}}'
            @endif">
                <p>{{$category->name}}</p>
            </div>
        @endforeach
        <br>
        @if ($pigrate)
            {{$categories->appends(request()->query())->links('pagination::bootstrap-5')->withClass('pagination-sm')}}    
        @else
            <a href="/books" class="btn btn-primary">More</a> 
        @endif
    </div>
</div>