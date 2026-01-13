{{-- <h1>{{ $subjectLine }}</h1>
<p>{!! nl2br(e($body)) !!}</p> --}}



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Design</title>
    <!-- email inline styles removed; prefer inline styles or precompiled templates for email delivery -->
</head>
<body>
    <div class="container">
        <h1>{{ $subjectLine }}</h1>
        <p>{!! nl2br(e($body)) !!}</p>
        <div class="footer">
            <p>This is an automatically generated email.</p>
        </div>
    </div>
</body>
</html>
