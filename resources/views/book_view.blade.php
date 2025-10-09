@extends('layout')
@section('title' , 'book' )

@section('content')
    {{-- 
    book cover 
    book name
    book discription
    book publish-year
    *    book author name ,id
    *    book categories name ,id
    books like it
    --}}
    {{-- {{dd($book->categories)}} --}}
    <style>
        .mainview{
            display: flex;
            margin: 10px;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: flex-start;
        }
        @media screen and (max-width: 770px) {
            .mainview{
            flex-direction: column;
            align-items: center;
            }

        }
        .mainview .cover{
           display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            align-content: space-around;
            justify-content: space-around;
            width: 70%; 
            max-width: 275px;
            padding: 5px 2px;
        }
        .mainview .cover img{
            max-width: 275px;
            width: 100%;
            object-fit:scale-down;
        }
        .book-info{
            margin: 15px
        }
        .book-info p a{
            background-color: rgb(222, 223, 223);
            margin-right: 5px;
            text-decoration: none;
            word-break: keep-all;
            color:blue;
        }
        .book-info button{
            padding: 0px;
            padding-left:3px 
        }
        .book-info button img{
            width: 35px;
            padding: 0px;
        }
    </style>
    <div class="mainview">
        <div class="cover">
            <img src="/storage/{{$book->cover_url}}" alt="book">
        </div>
        <div class="book-info">
           <h3>{{$book->title}}</h3>
           <p>{{$book->description}}</p>
           <p><b>published year:</b> {{$book->published_year}}</p>
           <p><b>Author name:</b> <a href="{{'/author/' . $book->author->id}}">{{$book->author['name']}}</a></p>
           <p><b>Author bio:</b> {{$book->author['name']}}</p>
            <p><b>Categories:</b>
            @foreach ($book->categories as $cat)
                <a href="{{'/search/category/' . $cat->id}}">{{$cat['name']}}</a>
            @endforeach
            </p>
            
            @if (Auth::check())
            {{-- 
                حاجة ترجعلي هي في كارت ولا لا  و فاليو الدات
                حاجة ترجعلي انتريست ولا لا 
            --}}
                @if ($book->available_copies >= 1)
                    <div>
                        <input type="date" value="{{$incart ? $due_date : ""}}" id="end-date-{{ $book->id }}">
                        <button class="btn btn-warning notify-btn"
                                data-book="{{ $book->id }}"
                                data-url="{{ route('toggle.cart') }}"
                                data-img-on="{{ asset('/storage/cart2.png') }}"
                                data-img-off="{{ asset('/storage/cart.png') }}"
                                data-date-input="end-date-{{ $book->id }}">
                            <img class="notify-icon" src="{{$incart? asset('/storage/cart2.png'):asset('/storage/cart.png') }}" alt="">
                        </button>
                    </div>

                @else
                    <button class="btn btn-info notify-btn"
                            data-book="{{ $book->id }}"
                            data-url="{{ route('interest') }}"
                            data-img-on="{{ asset('/storage/notify.png') }}"
                            data-img-off="{{ asset('/storage/notify2.png') }}">
                            Notify when Avilable
                        <img class="notify-icon" src="{{ $in_interest? asset('/storage/notify.png'): asset('/storage/notify2.png') }}" alt="">
                    </button>
                @endif
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        // النهارده
                        let today = new Date();
                        today.setDate(today.getDate() + 1)
                        // بعد أسبوعين
                        let twoWeeksLater = new Date();
                        twoWeeksLater.setDate(today.getDate() + 14);

                        // صياغة التاريخ YYYY-MM-DD
                        function formatDate(date) {
                            let year = date.getFullYear();
                            let month = String(date.getMonth() + 1).padStart(2, '0');
                            let day = String(date.getDate()).padStart(2, '0');
                            return `${year}-${month}-${day}`;
                        }

                        document.querySelectorAll('input[type="date"]').forEach(input => {
                            input.min = formatDate(today);
                            input.max = formatDate(twoWeeksLater);
                        });
                    });
                </script>

                <script>
                    document.querySelectorAll('.notify-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            let bookId = this.dataset.book;
                            let url = this.dataset.url;
                            let icon = this.querySelector('.notify-icon');

                            // لو فيه تاريخ مربوط بالزرار
                            let dateValue = null;
                            if (this.dataset.dateInput) {
                                let inputEl = document.getElementById(this.dataset.dateInput);
                                dateValue = inputEl ? inputEl.value : null;
                            }

                            let payload = {
                                book_id: bookId
                            };

                            if (dateValue) {
                                payload.due_at = dateValue; // أو أي اسم حقل أنت عايزه
                            }
                            fetch(url, {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Content-Type": "application/json"
                                },  
                                body: JSON.stringify(payload)
                            })
                            .then(res => res.json())
                            .then(data => {
                                if(data.status == undefined){

                                }
                                else if (data.status === true) {
                                    icon.src = this.dataset.imgOn;
                                    addalert(true , data.massage);
                                } else if(data.status === false) {
                                    icon.src = this.dataset.imgOff;
                                    addalert(false , data.massage)
                                }
                                else{}
                            })
                            // .catch(err => console.error(err));
                        });
                    });


                    
                </script>
            @endif
        </div>
        
    </div>
    <x-book-box :title="'Related'" :books="$like_this" :pigrate="true"   />
@endsection