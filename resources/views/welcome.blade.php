<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Paypal Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
      <div class="container mt-5 text-center">
                <h2>Laravel Paypal Example</h2>
                <a class="btn btn-primary" href="{{ route('make.payment') }}">Pay $100 via Paypal</a>
      </div>
</body>
</html>