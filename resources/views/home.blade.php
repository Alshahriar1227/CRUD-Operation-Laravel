<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo App</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }
        .container{
            width: 700px;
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
        button{
            background: #3498db;
            border: none;
            color: white;
            cursor: pointer;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        img{
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
        .btn-sm{
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 3px;
            cursor: pointer;
            border: none;
        }
        .edit-btn{ background: #2ecc71; color: white; }
        .del-btn{ background: #e74c3c; color: white; }
        .status-btn{ background: #8e44ad; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Todo</h2>

    <form action="/todos" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" placeholder="Enter name" required>
        <input type="number" name="price" placeholder="Enter price" required>
        <input type="file" name="picture">
        <button type="submit">Add Todo</button>
    </form>

    <h2>Todo List</h2>

    <table>
        <tr>
            <th>Picture</th>
            <th>Name</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($todos as $todo)
        <tr>
            <td>
                @if($todo->picture)
                    <img src="/pictures/{{ $todo->picture }}" alt="">
                @else
                    No Image
                @endif
            </td>
            <td>{{ $todo->name }}</td>
            <td>{{ $todo->price }} Tk</td>
            <td>
                <form action="/todos/status/{{ $todo->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn-sm status-btn">
                        {{ $todo->completed ? 'Completed' : 'Pending' }}
                    </button>
                </form>
            </td>
            <td>
                <a href="/todos/update/{{ $todo->id }}">
                    <button class="btn-sm edit-btn">Edit</button>
                </a>

                <form action="/todos/delete/{{ $todo->id }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('PATCH')
                    <button class="btn-sm del-btn">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
