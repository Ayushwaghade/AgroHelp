<?php
  include './database/db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Agro Help</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="./css/style.css" />
</head>

<body>
    <div class="container1">
        <div class="left container">
            <div class="inner-left">
                <h1>Help Agro</h1>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Minus eos
                    fugiat atque eius corporis, deserunt a odit. Laboriosam vel fuga
                    suscipit recusandae ea dolore assumenda qui doloremque sint.
                    Blanditiis, reiciendis.
                </p>
            </div>
            <img src="./assets/farmer.png" alt="image 1" />
        </div>
        <div class="right">
            <div class="page container">
                <?php include './loginPages/login.php'; ?>
            </div>
        </div>
    </div>
</body>

</html>