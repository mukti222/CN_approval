@extends('master')
@section('content')

<div class="container">
    <div class="header-section" style="margin-bottom: 30px;">
        <h2>Welcome, Writer!</h2>
        <p>ID/Your User ID is: {{ $userId }}</p>
    </div>

    <div class="content-section">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>Your Books</h1>
            <a href="{{ url('/add-book') }}" class="add-button">Add Book</a>
        </div>

        <div class="grid-books">
            @foreach($books as $book)
                <div class="book-card">
                    <div class="book-content">
                        <h2>{{ $book->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($book->content, 100) }}</p>
                        @if($book->cover_image)
                            <div class="book-image">
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover">
                            </div>
                        @endif
                    </div>
                    <div class="book-actions">
                        <a href="{{ route('book.edit', $book->id) }}" class="edit-button">Edit</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>

    .container{
        padding : 30px
    }
    .add-button {
        display: inline-block;
        background-color: #28a745;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
        transition: background-color 0.3s;
    }

    .add-button:hover {
        background-color: #218838;
    }

    .grid-books {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .book-card {
        background-color: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .book-content {
        flex: 1;
    }

    .book-card h2 {
        margin-top: 0;
        font-size: 18px;
        color: #333;
        margin-bottom: 10px;
    }

    .book-card p {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
    }

    .book-image {
        margin: 15px 0;
    }

    .book-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 4px;
    }

    .book-actions {
        margin-top: auto;
        text-align: right;
    }

    .edit-button {
        background-color: #007bff;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.3s;
    }

    .edit-button:hover {
        background-color: #0056b3;
    }
</style>

@endsection