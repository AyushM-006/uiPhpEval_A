<?php

include 'db.php';

if (!isset($_SESSION['id'])) {
    header("Location:login.pdf");
}
$result = $conn->query("select * from plants");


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
    <link rel="stylesheet" href="style.css">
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
                            <a class="nav-link active" href="#" aria-current="page">Home
                                <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="nav-item">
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

        <div
            class="container">
            <!-- Flexbox container for aligning the toasts -->
            <div
                aria-live="polite"
                aria-atomic="true"
                class="d-flex justify-content-center align-items-center"
                style="min-height: 200px">
                <!-- Then put toasts within -->
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <strong class="me-auto">Welcome, <?= $_SESSION['name'] ?></strong>
                        <small>a few while ago...</small>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        Welcome to GreenLeaf
                    </div>
                </div>
            </div>

            <script>
                const toastEl = document.querySelector(".toast");
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            </script>


        </div>

        <div id="carouselId" class="carousel slide m-5" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="First slide"></li>
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="1"
                    aria-label="Second slide"></li>
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="2"
                    aria-label="Third slide"></li>
            </ol>
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSZZdlzK4uxns4tdLqWijuS2e6wkEjrlTYlDo7pGyWyAQ&s=10"
                        class="w-100 d-block"
                        alt="First slide"
                        height="300px"
                        width="500px" />
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Indoor Plants</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSI5Em_WBgPYiHVXQNS0YTbb6cot4JWkPEBcepNreT8Dw&s=10"
                        class="w-100 d-block"
                        alt="Second slide"
                        height="300px"
                        width="500px" />
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Flowering Plants</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT-tpzY5PU6bzds9znT02JPqLXqatiaWnCZh6Z9owvIVg&s=10"
                        class="w-100 d-block"
                        alt="Third slide"
                        height="300px"
                        width="500px" />
                    <div class="carousel-caption d-none d-md-block">
                        <h3>Outdoor Plants</h3>
                    </div>
                </div>
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <div
            class="container">
            <div
                class="table-responsive">
                <table border="2" cellpadding="40"
                    class="table table-primary">
                    <thead class="thead">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Plant Name</th>
                            <th scope="col">Botanical Name</th>
                            <th scope="col">Plant Category</th>
                            <th scope="col">Selling Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Sunlight Requirement</th>
                            <th scope="col">Watering Frequency</th>
                            <th scope="col">Supplier Email</th>
                            <th scope="col">Added Date</th>
                            <th scope="col">Action</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr class="">
                                <td scope="row"><?= $row['id'] ?></td>
                                <td scope="row"><?= $row['plant_name'] ?></td>
                                <td scope="row"><?= $row['botanical_name'] ?></td>
                                <td scope="row"><?= $row['plant_category'] ?></td>
                                <td scope="row"><?= $row['price'] ?></td>
                                <td scope="row"><?= $row['quantity'] ?></td>
                                <td scope="row"><?= $row['sunlight_requirement'] ?></td>
                                <td scope="row"><?= $row['watering_frequency'] ?></td>
                                <td scope="row"><?= $row['supplier_email'] ?></td>
                                <td scope="row"><?= $row['added_date'] ?></td>
                                <td scope="row">
                                    <a
                                        name=""
                                        id=""
                                        class="btn btn-success"
                                        href="edit.php?id=<?= $row['id'] ?>"
                                        role="button">Edit</a>

                                </td>
                                <td scope="row">
                                    <a
                                        name=""
                                        id=""
                                        class="btn btn-danger"
                                        href="delete.php?id=<?= $row['id'] ?>"
                                        role="button">Delete</a>
                                </td>

                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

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