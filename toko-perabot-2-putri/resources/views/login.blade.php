<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Login Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container min-vh-100 d-flex align-items-center justify-content-center">
            <div class="card border-0 shadow p-4" style="width:100%;max-width:420px">
                <h3 class="text-center mb-1">Toko Perabot 2 Putri</h3>
                <p class="text-center text-muted">Login Administrator</p>
                @if(session('error'))
                    <div class="alert alert-danger">{{session('error')}}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{$errors->first()}}</div>
                @endif
                <form method="POST" action="{{route('actionLogin')}}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input class="form-control" type="email" name="email" value="{{old('email')}}" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                    <button class="btn btn-success w-100">Login</button>
                </form>
                <a class="text-center mt-3" href="{{route('home')}}">Kembali ke website</a>
            </div>
        </div>
    </body>
</html>
