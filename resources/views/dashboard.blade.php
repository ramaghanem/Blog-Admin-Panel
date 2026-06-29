<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Dashboard</h2>

    <div class="card p-4 shadow-sm">

        <h5>Total Posts: {{ $postsCount }}</h5>

        <hr>

        <h5>Total Categories: {{ $categoriesCount }}</h5>

        <hr>

        <h5>Total Comments: {{ $commentsCount }}</h5>

        <hr>

        <h5>Featured Posts: {{ $featuredPostsCount }}</h5>

    </div>

</div>

</body>

</html>
