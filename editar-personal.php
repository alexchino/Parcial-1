<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
include_once('./conf/conf.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener datos actuales del personal
$seleccion = "SELECT * FROM personal WHERE id=$id";
$ejecutar = mysqli_query($con, $seleccion);
$datos = mysqli_fetch_assoc($ejecutar);

// Procesar formulario
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nombre = $_POST['Nombre'];
    $telefono = $_POST['Telefono'];
    $direccion = $_POST['Direccion'];
    $colonia = $_POST['colonia'];
    $calle = $_POST['calle'];
    $apartamento = $_POST['apartamento'];
    $estadoCivil = $_POST['EstadoCivil'];
    $sexo = $_POST['Sexo'];
    $dui = $_POST['dui'];

    // Validar nombre único (excepto este registro)
    $validarNombre = "SELECT COUNT(*) as total FROM personal WHERE Nombre='$nombre' AND id != $id";
    $resNombre = mysqli_query($con, $validarNombre);
    $rowNombre = mysqli_fetch_assoc($resNombre);
    if($rowNombre['total'] > 0){
        echo "<script>alert('❌ El nombre ya está registrado, intente con otro.'); window.history.back();</script>";
        exit;
    }

    // Validar DUI único (excepto este registro)
    $validarDui = "SELECT COUNT(*) as total FROM personal WHERE dui='$dui' AND id != $id";
    $resDui = mysqli_query($con, $validarDui);
    $rowDui = mysqli_fetch_assoc($resDui);
    if($rowDui['total'] > 0){
        echo "<script>alert('❌ El DUI ya está registrado en otro personal.'); window.history.back();</script>";
        exit;
    }

    // Manejo de fotografía
    if(!empty($_FILES['Fotografia']['name'])){
        $carpeta = "uploads/";
        if(!file_exists($carpeta)) mkdir($carpeta,0777,true);
        $fotoNueva = $carpeta . basename($_FILES['Fotografia']['name']);
        move_uploaded_file($_FILES['Fotografia']['tmp_name'], $fotoNueva);
    } else {
        $fotoNueva = ($sexo==='F') ? 'img/F.png' : (($sexo==='M') ? 'img/M.jpg' : 'img/default.png');
    }

    // Actualizar registro
    $update = "UPDATE personal SET 
        Nombre='$nombre',
        Telefono='$telefono',
        Direccion='$direccion',
        dui='$dui',
        colonia='$colonia',
        calle='$calle',
        apartamento='$apartamento',
        EstadoCivil='$estadoCivil',
        Fotografia='$fotoNueva'
        WHERE id=$id";

    if(mysqli_query($con,$update)){
        echo "<script>alert('✅ Datos actualizados correctamente'); window.location='personal.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Error al actualizar: ".mysqli_error($con)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Editar Personal</title>
<style>
    .contenido { margin: 40px; }
    .preview { width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid #ddd; display:block; margin-bottom:10px; }
</style>
</head>
<body>
<?php include_once('nav.php'); ?>

<div class="contenido">
<form action="" method="POST" enctype="multipart/form-data" class="form-control p-3">
    <label for="Nombre" class="form-label">Nombre</label>
    <input type="text" name="Nombre" id="Nombre" class="form-control" required value="<?php echo $datos['Nombre']; ?>">

    <label for="Telefono" class="form-label mt-2">Teléfono</label>
    <input type="text" name="Telefono" id="Telefono" class="form-control" required value="<?php echo $datos['Telefono']; ?>">

    <label for="Direccion" class="form-label mt-2">Dirección</label>
    <input type="text" name="Direccion" id="Direccion" class="form-control" value="<?php echo $datos['Direccion']; ?>">

    <label for="dui" class="form-label mt-2">DUI</label>
    <input type="text" name="dui" id="dui" class="form-control" required value="<?php echo $datos['dui']; ?>">

    <label for="colonia" class="form-label mt-2">Colonia</label>
    <input type="text" name="colonia" id="colonia" class="form-control" value="<?php echo $datos['colonia']; ?>">

    <label for="calle" class="form-label mt-2">Calle</label>
    <input type="text" name="calle" id="calle" class="form-control" value="<?php echo $datos['calle']; ?>">

    <label for="apartamento" class="form-label mt-2">Apartamento</label>
    <input type="text" name="apartamento" id="apartamento" class="form-control" value="<?php echo $datos['apartamento']; ?>">

    <label for="EstadoCivil" class="form-label mt-2">Estado Civil</label>
    <select name="EstadoCivil" id="EstadoCivil" class="form-control" required>
        <option value="Soltero" <?php if($datos['EstadoCivil']=='Soltero') echo 'selected'; ?>>Soltero</option>
        <option value="Casado" <?php if($datos['EstadoCivil']=='Casado') echo 'selected'; ?>>Casado</option>
        <option value="Divorciado" <?php if($datos['EstadoCivil']=='Divorciado') echo 'selected'; ?>>Divorciado</option>
        <option value="Viudo" <?php if($datos['EstadoCivil']=='Viudo') echo 'selected'; ?>>Viudo</option>
    </select>

    <label for="Sexo" class="form-label mt-3">Sexo</label>
    <select name="Sexo" id="Sexo" class="form-control" required onchange="actualizarIcono()">
        <option value="">-- Seleccione --</option>
        <option value="F" <?php if(strpos($datos['Fotografia'],'F.png')!==false) echo 'selected'; ?>>Femenino</option>
        <option value="M" <?php if(strpos($datos['Fotografia'],'M.jpg')!==false) echo 'selected'; ?>>Masculino</option>
    </select>

    <label class="form-label mt-3">Icono asignado</label>
    <img id="iconPreview" class="preview" src="<?php echo $datos['Fotografia']; ?>" alt="Vista previa">

    <label for="Fotografia" class="form-label mt-2">Cambiar Fotografía </label>
    <input type="file" name="Fotografia" id="Fotografia" class="form-control">

    <br>
    <input type="submit" class="btn btn-primary w-100 mt-3" value="Actualizar">
</form>
</div>

<script>
function actualizarIcono(){
    const sexo = document.getElementById('Sexo').value;
    const preview = document.getElementById('iconPreview');
    if(sexo==='F'){
        preview.src='img/F.png';
    } else if(sexo==='M'){
        preview.src='img/M.jpg';
    } else {
        preview.src='img/default.png';
    }
}
</script>

</body>
</html>
