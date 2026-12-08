<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Match</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Add Match</h2>
        <a href="{{ route('matches.index') }}" class="btn btn-secondary">Back</a>
    </div>
    @include('matches.form', ['submitLabel' => 'Save Match'])
</div>
</body>
</html>
