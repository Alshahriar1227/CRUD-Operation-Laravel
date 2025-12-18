<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Todo</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }
        .container{
            width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2{
            margin-bottom: 10px;
        }
        form input, form button{
            padding: 10px;
            margin: 6px 0;
            width: 100%;
        }
        img{
            width: 120px;
            height: 120px;
            object-fit: cover;
            display: block;
            margin-bottom: 10px;
        }
        button{
            background: #3498db;
            border: none;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Todo</h2>

    <form action="/todos/update/{{ $todo->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <input type="text" name="name" value="{{ $todo->name }}" required>
        <input type="number" name="price" value="{{ $todo->price }}" required>

        <p>Current Image:</p>
        @if($todo->picture)
            <img src="/pictures/{{ $todo->picture }}">
        @else
            <p>No image uploaded</p>
        @endif

        <input type="file" name="picture">

        <button type="submit">Update Todo</button>
    </form>
</div>

</body>
</html>
