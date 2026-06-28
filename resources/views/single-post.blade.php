<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-body">

            <h2 class="fw-bold mb-3">
                {{ $post->title }}
            </h2>

            <p class="text-muted">
                {{ $post->content }}
            </p>

            <hr>

            <h6 class="mb-3">Categories:</h6>

            @foreach($post->categories as $category)

                <a href="/category/{{ $category->id }}"
                   class="badge bg-dark text-decoration-none me-1">

                    {{ $category->name }}

                </a>

            @endforeach

            <br><br>

            <a href="/" class="btn btn-outline-dark">
                Back to Home
            </a>

        </div>

    </div>

</div>

</body>
</html>
