<?php

session_start(); // necessário para usar $_SESSION

// --- Parte PHP ---
// Aqui você pode processar o login se o formulário for enviado.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = trim($_POST["senha"] ?? "");
}
?>

<!doctype html>
<html lang="pt-br" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Login</title>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<div class="d-flex align-items-center py-4 ">
    <main class="form-signin w-100 m-auto d-flex justify-content-center">
        <div class="card col-md-6 p-3 m-0 bd-example d-flex justify-content-center">
            <form class=" text-center d-grid gap-4" method="post" action="process-autentication.php">
                <img class="mb-4" src="./assets/tableImage.png" style="justify-self: center;" alt="" width="72"
                    height="57" />
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                <div class="form-floating">
                    <input type="email" name="email" class="form-control" id="floatingInput"
                        placeholder="name@example.com" />
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating">
                    <input type="password" name="password" class="form-control" id="floatingPassword"
                        placeholder="Password" />
                    <label for="floatingPassword">Password</label>
                </div>
                <div class="form-check text-start my-3">
                    <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault" />
                    <label class="form-check-label" for="checkDefault">
                        Remember me
                    </label>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit" name="botaoAutenticar">
                    Sign in
                </button>

                <p class="mt-3">
                    Don't have an account?
                    <a href="register.php">Register</a>
                </p>


                <p class="mt-5 mb-3 text-body-secondary">&copy; 2017–2025</p>
            </form>
        </div>

    </main>
    <script src="../assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
</div>

</html>