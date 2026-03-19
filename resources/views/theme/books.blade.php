@foreach ($book as $book)
    <tr>
        <th scope="row"></th>
        <th scope="row">{{ $book->id }}</th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">
            <img height="100px" src="/uploads/covers/{{ $book->cover_image }}" alt="">
        </th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">{{ $book->author_name }}</th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">{{ $book->book_title }}</th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">{{ $book->description }}</th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">{{ $book->price }}</th>
        <th scope="row"></th>
        <th scope="row"></th>
        <th scope="row">{{ $book->status }}</th>
        <th style="transform: translate(170px)">
            <form action="{{ route('delete.book', $book->id) }}" id="myForm" method="POST">
                @csrf
                <button href="#" class="btn btn-danger" id="submitLink" style="height: 40px">Delete</button>
            </form>
        </th>
        <th scope="row"></th>
    </tr>
@endforeach