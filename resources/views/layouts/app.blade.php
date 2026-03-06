<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .top-bar {
            background: #f8f9fa;
            padding: 14px 10px 18px;
            margin-bottom: 20px;
        }

        .page-wrap {
            max-width: 1040px;
            margin-left: 260px;
            margin-right: 40px;
        }

        .music-card {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 26px;
            margin-bottom: 14px;
            background: #fff;
        }

        .music-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .music-meta,
        .music-genre {
            font-size: 14px;
            margin-bottom: 2px;
        }

        @media (max-width: 1200px) {
            .page-wrap {
                margin: 0 auto;
                padding: 0 16px;
            }
        }
    </style>
</head>

<body>
    <div class="top-bar">
        <h1 class="h2 fw-semibold m-0">Music Gallery</h1>
    </div>

    <div class="page-wrap">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>