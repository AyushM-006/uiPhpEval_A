<?php

include 'db.php';
if(!isset($_SESSION['id'])){
    header("Location:login.php");
}
if (isset($_GET['id'])) {
    $sql = $conn->prepare("select * from plants where id = ?");
    $sql->bind_param('i', $_GET['id']);
    $sql->execute();

    $result = $sql->get_result()->fetch_assoc();


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = $_POST['name'];
        $bname = $_POST['bname'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $sun = $_POST['sun'];
        $water = $_POST['water'];
        $email = $_POST['email'];
        $date = $_POST['date'];

        $sql = $conn->prepare("insert into plants(plant_name,botanical_name,plant_category,price,quantity,sunlight_requirement,watering_frequency,supplier_email,added_date) values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param('sssiissss', $name, $bname, $category, $price, $quantity, $sun, $water, $email, $date);
        if ($sql->execute()) {
            header("Location:dashboard.php");
        }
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
        <nav
            class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="">GreenLeaf</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link " href="#" aria-current="page">Home
                                <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="insert.php">Add Plant</a>
                        </li>
                    </ul>
                    <a
                        name=""
                        id=""
                        class="btn btn-primary"
                        href="pdf.php"
                        role="button">Generate PDF</a> &nbsp;&nbsp;&nbsp;
                    <a
                        name=""
                        id=""
                        class="btn btn-warning"
                        href="csv.php"
                        role="button">Generate CSV</a>&nbsp;&nbsp;&nbsp;
                    <a
                        name=""
                        id=""
                        class="btn btn-success"
                        href="logout.php"
                        role="button">Logout</a>
                </div>
            </div>
        </nav>

    </header>
    <main>
        <h2 class="text-center mt-5">Update plant</h2>
        <div
            class="container col-6 mt-5 p-4 rounded bordered shadow">
            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['plant_name'] ?>" />
                    <label for="formId1">Plant Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="bname"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['botanical_name'] ?>" />
                    <label for="formId1">Botanical Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="category"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['plant_category'] ?>" />
                    <label for="formId1">Plant Category</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="number"
                        class="form-control"
                        name="price"
                        id="formId1"
                        placeholder="" value="<?= $result['price'] ?>" />
                    <label for="formId1">Selling Price</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="number"
                        class="form-control"
                        name="quantity"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['quantity'] ?>" />
                    <label for="formId1">Available Quantity</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="sun"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['sunlight_requirement'] ?>" />
                    <label for="formId1">Sunlight Requirement</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="water"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['watering_frequency'] ?>" />
                    <label for="formId1">Watering Frequency</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id="formId1"
                        placeholder="" value="<?= $result['supplier_email'] ?>" />
                    <label for="formId1">Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id="formId1"
                        placeholder=""
                        value="<?= $result['added_date'] ?>" />
                    <label for="formId1">Added Date</label>
                </div>

                <button
                    type="submit"
                    class="btn btn-success">
                    Update
                </button>
                <a
                    name=""
                    id=""
                    class="btn btn-primary"
                    href="dashboard.php"
                    role="button">Back to dashboard</a>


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