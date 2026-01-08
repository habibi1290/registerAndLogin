<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    @vite(['resources/js/app.js'])
    <title>register</title>
</head>
<body>


@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container text-center">
    <div class="row">
        <form autocomplete="off" method="post" action="{{ route('register.success') }}">
            @csrf
            <div class="mb-4">
                <h1>Bitte registrieren Sie sich</h1>
            </div>
            <div class="mb-3">
                <label for="exampleInputName1" class="form-label">Vorname</label>
                <input type="text" name="name" class="form-control text-center" id="exampleInputName1">
            </div>
            <div class="mb-3">
                <label for="exampleInputNachname1" class="form-label">Nachname</label>
                <input type="text" name="lastname" class="form-control text-center" id="exampleInputNachname1">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email-addresse</label>
                <input type="email" name="email" autocomplete="off" class="form-control text-center" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Passwort</label>
                <input type="password" name="password" autocomplete="current-password" class="form-control text-center" id="password">
            </div>
            <div class="d-flex align-items-center">
                <span class="tip me-2" id="passwort-hint" style="cursor:pointer;">!</span>
            </div>
            <div class="popup p-3" id="popup-window">
                <h1 class="password-regeln fs-5">Passwort Regeln</h1>
                <ul class="mb-0 ps-3">
                    <li>Mindestens 8 Zeichen</li>
                    <li>Mindestens ein Großbuchstabe</li>
                    <li>Mindestens ein Kleinbuchstabe</li>
                    <li>Mindestens eine Zahl</li>
                    <li>Mindestens ein Sonderzeichen</li>
                </ul>
            </div>


            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Passwort bestätigen</label>
                <input type="password" name="password_confirmation" class="form-control text-center" id="password_confirmation">
            </div>

            <button type="submit" class="btn btn-primary">registrieren</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
