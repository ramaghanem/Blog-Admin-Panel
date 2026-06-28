<!DOCTYPE html>
<html>

<head>
    <title>Blog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1 class="text-center mb-5">Blog Posts</h1>

        @foreach ($posts as $post)
            <div class="card mb-4 shadow-sm">

                <div class="card-body">

                    <h3 class="card-title">
                        <a href="/post/{{ $post->id }}" class="text-dark text-decoration-none fw-bold">
                            {{ $post->title }}
                        </a>
                    </h3>

                    <h6 class="mt-3 mb-2">Categories:</h6>

                    @foreach ($post->categories as $category)
                        <a href="/category/{{ $category->id }}" class="badge bg-dark text-decoration-none me-1">

                            {{ $category->name }}

                        </a>
                    @endforeach

                    <br><br>

                    <a href="/post/{{ $post->id }}" class="btn btn-outline-dark">
                        Read More
                    </a>

                </div>

            </div>
        @endforeach

    </div>

</body>

</html>
