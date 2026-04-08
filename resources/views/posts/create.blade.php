<h1>Add Book</h1>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <label>Book Title:</label><br>
    <input type="text" name="title"><br><br>

    <label>Author:</label><br>
    <textarea name="body"></textarea><br><br>

    <button type="submit">Save</button>
</form>