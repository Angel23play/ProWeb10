<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIR - Reporte de Incidencias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- Leaflet CSS (¡necesario!) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="./Styles/style.css">
</head>

<body>
    <?php include('./Views/Components/navbar.php'); //navbar
    ?>
    <?php
    $vista = $_GET['vista'] ?? 'home';

    switch ($vista) {
        //Vistas Principales
        case 'home':
            include('./Views/home.php');
            break;
        case 'Incidencias':
            include('./Views/Incidencias.php');
            break;
        case 'Perfil':
            include('./Views/Perfil.php');
            break;

        case 'Acerca':
            include('./Views/Acerca.php');
            break;
            //Vistas de Listados (Admin)

    }
    ?>
    <?php include('./Views/Components/footer.php'); //footer
    ?>
</body>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</html>