<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background-color: #f4f4f4;
        }
        form {
            background: white;
            padding: 2rem;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="file"] {
            margin-bottom: 1rem;
        }
        button {
            padding: 0.5rem 1rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<form action="{{route('article.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <h2>Create a New Post</h2>

    <label for="title">Title</label>
    <input type="text" id="title" name="title" required>

    <label for="content">Content</label>
    <textarea id="content" name="content" rows="5" required></textarea>

    <label for="image">Image</label>
    <input type="file" id="image" name="image" accept="image/*">

    <label for="category">Category</label>
    <select id="category" name="category" required>
        <option value="">-- Select Category --</option>
    @foreach($categories as $category)
        <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach

        <option value="announcement">Announcement</option>
    </select>
    <button type="submit">Submit</button>
</form>

</body>
</html>
