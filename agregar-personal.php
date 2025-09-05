<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
include_once('./conf/conf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Agregar personal</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
        }
        .preview {
            display: block;
            margin: 10px auto;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
        }
    </style>
</head>
<body>
<?php include_once('nav.php'); ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow p-4">
            <h3 class="mb-4 text-center">Agregar Personal</h3>

            <form action="" method="post">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" name="Nombre" id="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="Telefono" id="telefono" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="dui" class="form-label">DUI</label>
                    <input type="text" name="dui" id="dui" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="fechaRegistro" class="form-label">Fecha de Registro</label>
                    <input type="date" name="fechaRegistro" id="fechaRegistro" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" name="Direccion" id="direccion" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="colonia" class="form-label">Colonia</label>
                    <input type="text" name="colonia" id="colonia" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="calle" class="form-label">Calle</label>
                    <input type="text" name="calle" id="calle" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="apartamento" class="form-label">Apartamento</label>
                    <input type="text" name="apartamento" id="apartamento" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="EstadoCivil" class="form-label">Estado Civil</label>
                    <select name="EstadoCivil" id="EstadoCivil" class="form-control" required>
                        <option value="">-- Seleccione --</option>
                        <option value="Soltero">Soltero</option>
                        <option value="Casado">Casado</option>
                        <option value="Divorciado">Divorciado</option>
                        <option value="Viudo">Viudo</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="Sexo" class="form-label">Sexo</label>
                    <select name="Sexo" id="Sexo" class="form-control" required onchange="actualizarIcono()">
                        <option value="">-- Seleccione --</option>
                        <option value="F">Femenino</option>
                        <option value="M">Masculino</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icono asignado</label>
                    <img id="iconPreview" class="preview" src="img/default.png" alt="Vista previa">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function actualizarIcono() {
        const sexo = document.getElementById("Sexo").value;
        const preview = document.getElementById("iconPreview");

        if (sexo === "F") {
            preview.src = "img/F.png";
        } else if (sexo === "M") {
            preview.src = "img/M.jpg";
        } else {
            preview.src = "img/default.png";
        }
    }
</script>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['Nombre'];
    $telefono = $_POST['Telefono'];
    $dui = $_POST['dui'];
    $fechaR = $_POST['fechaRegistro'];
    $direccion = $_POST['Direccion'];
    $colonia = $_POST['colonia'];
    $calle = $_POST['calle'];
    $apartamento = $_POST['apartamento'];
    $estadoCivil = $_POST['EstadoCivil'];
    $sexo = $_POST['Sexo'];

    // Asignar ícono según sexo
    if ($sexo === "F") {
        $fotoNombre = "img/F.png";
    } else if ($sexo === "M") {
        $fotoNombre = "img/M.jpg";
    } else {
        $fotoNombre = "img/default.png";
    }

    // Validar nombre único
    $validarNombre = "SELECT COUNT(*) as total FROM personal WHERE Nombre = '$nombre'";
    $resNombre = mysqli_query($con, $validarNombre);
    $rowNombre = mysqli_fetch_assoc($resNombre);

    if ($rowNombre['total'] > 0) {
        echo "<script>alert('❌ El nombre ya está registrado, intente con otro.'); window.location='agregar-personal.php';</script>";
        exit;
    }

    $dui = $_POST['dui'];

// Validar DUI único (excepto el registro actual)
$validarDui = "SELECT COUNT(*) as total FROM personal WHERE dui='$dui' AND id != $id";
$resDui = mysqli_query($con, $validarDui);
$rowDui = mysqli_fetch_assoc($resDui);

if ($rowDui['total'] > 0) {
    echo "<script>alert('❌ El DUI ya está registrado en otro personal.'); window.history.back();</script>";
    exit;
}

    // Insertar en la BD
    $insertar = "INSERT INTO personal 
        (Nombre, Telefono, dui, fechaRegistro, Direccion, colonia, calle, apartamento, EstadoCivil, Fotografia)
        VALUES 
        ('$nombre','$telefono','$dui','$fechaR','$direccion','$colonia','$calle','$apartamento','$estadoCivil','$fotoNombre')";

    $ejecucion = mysqli_query($con, $insertar);

    if ($ejecucion) {
        echo "<script>alert('✅ Registro agregado con éxito'); window.location='personal.php';</script>";
    } else {
        echo "<script>alert('❌ Error al registrar'); window.location='agregar-personal.php';</script>";
    }
}
?>
`