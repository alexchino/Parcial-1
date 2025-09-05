<<<<<<< HEAD
<?php 
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
=======
<?php
session_start();
// echo "Bienvenido ".$_SESSION['usuario'];

if(isset($_SESSION['usuario'])== null){
    Header('Location: index.php');
>>>>>>> cc42a84b271817e06bbeb29fb1fad76c34fbfbfd
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<<<<<<< HEAD
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contenido</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Highcharts -->
 <!-- Highcharts -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/sankey.js"></script>
<script src="https://code.highcharts.com/modules/dependency-wheel.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

  <style>
    @import url("https://code.highcharts.com/css/highcharts.css");
    * {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    h2, h3 {
        text-align: center;
    }
    .highcharts-description {
        margin: 0.3rem 10px;
    }
    @media (prefers-color-scheme: dark) {
        body {
            background-color: #141414;
            color: #ffffff;
        }
    }
  </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <a class="navbar-brand" href="#"> DEV</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="home.php">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="usuarios.php">Usuarios</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="personal.php">Personal</a>
          </li>
        </ul>
        <a class="btn btn-danger" href="index.php">Cerrar sesión</a>
      </div>
    </nav>

    <!-- Highcharts -->
    <figure class="highcharts-figure">
        <div id="container"></div>
        <p class="highcharts-description">
          
        </p>
    </figure>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Highcharts Config -->
    <script>
      Highcharts.chart("container", {
        title: { text: "Highcharts Dependency Wheel" },
        series: [{
          keys: ["from", "to", "weight"],
          data: [
            ["Brazil", "Portugal", 5],
            ["Brazil", "France", 1],
            ["Brazil", "Spain", 1],
            ["Brazil", "England", 1],
            ["Canada", "Portugal", 1],
            ["Canada", "France", 5],
            ["Canada", "England", 1]
          ],
          type: "dependencywheel",
          name: "Flujos",
          dataLabels: {
            color: "#333",
            style: { textOutline: "none" },
            textPath: { enabled: true },
            distance: 10,
          },
          size: "95%",
        }],
      });
    </script>
</body>
</html>
=======
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/dashboards/dashboards.js"></script>
    <script src="https://code.highcharts.com/dashboards/modules/layout.js"></script>
    <title>Panel Contentido</title>
    
     <style>
@import url("https://code.highcharts.com/css/highcharts.css");
@import url("https://code.highcharts.com/dashboards/css/datagrid.css");
@import url("https://code.highcharts.com/dashboards/css/dashboards.css");

* {
    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Helvetica,
        Arial,
        "Apple Color Emoji",
        "Segoe UI Emoji",
        "Segoe UI Symbol",
        sans-serif;
}

h2,
h3 {
    text-align: center;
}

#csv {
    display: none;
}

/* LARGE */
@media (max-width: 1200px) {
    #top-left,
    #top-right {
        flex: 1 1 50%;
    }
}

/* MEDIUM */
@media (max-width: 992px) {
    #top-left,
    #top-right {
        flex: 1 1 50%;
    }
}

/* SMALL */
@media (max-width: 576px) {
    #top-left,
    #top-right {
        flex: 1 1 100%;
    }
}

.highcharts-description {
    margin: 0.3rem 10px;
}


@media (prefers-color-scheme: dark) {
    body {
        background-color: #141414;
        color: #ffffff;
    }
}
     </style>
</head>
<body>
<?php
include_once('./nav.php');
?>
<div id="container"></div>
<pre id="csv">
    Vegetable,Amount
Broccoli,44
Carrots,51
Corn,38
Cucumbers,45
Onions,57
Potatos,62
Spinach,35
Tomatos,61
</pre>
</body>
</html>
<script src="graf.js"></script>
>>>>>>> cc42a84b271817e06bbeb29fb1fad76c34fbfbfd
