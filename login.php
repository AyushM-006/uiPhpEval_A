<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];


    $result = $conn->prepare("select id, name,password from users where email=?");
    $result->bind_param('s', $email);
    $result->execute();
    $result->bind_result($id, $name, $password);
    $result->fetch();

    if (password_verify($pwd, $password)) {
        $_SESSION['id'] = $id;
        $_SESSION['name'] = $name;
        header("Location:dashboard.php");
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main>
        <h2 class="text-center mt-5">Login to Start</h2>
        <div
            class="container col-6 mt-5 p-4 rounded bordered shadow">
            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="password"
                        class="form-control"
                        name="pwd"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Passsword</label>
                </div>


                <button
                    type="submit"
                    class="btn btn-success">
                    Login
                </button>

            </form>
        </div>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>