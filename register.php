<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pwd = password_hash($_POST['pwd'],PASSWORD_BCRYPT);
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $addr = $_POST['addr'];
    $city = $_POST['city'];
    $accType = $_POST['accType'];
    $contact = $_POST['contact'];

    $sql = $conn->prepare("insert into users(name,email,password,phone_number,dob,address,city,account_type,preferred_contact) values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param('sssssssss', $name,$email,$pwd,$phone,$dob,$addr,$city,$accType,$contact);
    if($sql->execute()){
        header("Location:login.php");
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
        <h2 class="text-center mt-5">Register to Continue</h2>
        <div
            class="container col-6 mt-5 p-4 rounded bordered shadow">
            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Full Name</label>
                </div>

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
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="phone"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Phone Number</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="date"
                        class="form-control"
                        name="dob"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Date of Birth</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="addr"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">Address</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="city"
                        id="formId1"
                        placeholder="" />
                    <label for="formId1">City</label>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Account Type</label>
                    <select
                        class="form-select form-select-lg"
                        name="accType"
                        id="">
                        <option selected>Select one</option>
                        <option value="customer">Customer</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Preferred Contact</label>
                    <select
                        class="form-select form-select-lg"
                        name="contact"
                        id="">
                        <option selected>Select one</option>
                        <option value="email">Email</option>
                        <option value="sms">SMS</option>
                        <option value="phone">Phone</option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Register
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