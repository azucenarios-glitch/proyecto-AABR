<?php
$mysqli = include "conexion.php";
requerirRol(['ADMINISTRADOR']);

// ---------- BAJA ----------
if (isset($_GET["baja"])) {
    $id = (int) $_GET["baja"];
    $stmt = $mysqli->prepare("UPDATE profesores SET ESTATUS = 'BAJA' WHERE ID_PROFESORES = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: cru_profesores.php");
    exit;
}

// ---------- LISTADO ----------
$resultado = $mysqli->query("SELECT ID_PROFESORES AS idprof, CLAVE AS clave, NOMBRE AS nombre, APELLIDO_PATERNO AS apaterno, APELLIDO_MATERNO AS amaterno, CORREO AS correo, TELEFONO AS telefono FROM profesores WHERE ESTATUS = 'ALTA'");
$profesores = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Profesores</title>
    <link href="<?= $base ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #090512;
            --bg-panel: #130924;
            --bg-card: #1a0d30;
            --border-purple: #6f2dbd;
            --border-subtle: #3b1c6e;
            --accent-purple: #7c3aed;
            --accent-purple-hover: #6d28d9;
            --accent-blue: #2563eb;
            --accent-blue-hover: #1d4ed8;
            --text-main: #ffffff;
            --text-muted: #ffffff;
        }

        body.dark-school-theme {
            background-color: var(--bg-main);
            color: #ffffff;
            min-height: 100vh;
        }

        .dark-school-theme,
        .dark-school-theme h1,
        .dark-school-theme h2,
        .dark-school-theme h3,
        .dark-school-theme h4,
        .dark-school-theme h5,
        .dark-school-theme h6,
        .dark-school-theme p,
        .dark-school-theme label,
        .dark-school-theme td,
        .dark-school-theme th,
        .dark-school-theme span,
        .dark-school-theme div {
            color: #ffffff;
        }

        .dark-school-theme .navbar,
        .dark-school-theme .dropdown-menu {
            background-color: var(--bg-panel) !important;
            border-color: var(--border-subtle) !important;
        }

        .dark-school-theme .nav-link,
        .dark-school-theme .navbar-brand,
        .dark-school-theme .dropdown-item {
            color: #ffffff !important;
        }

        .dark-school-theme .dropdown-item:hover,
        .dark-school-theme .nav-link.active {
            background-color: var(--accent-purple) !important;
            color: #ffffff !important;
        }

        .panel-shell {
            background-color: var(--bg-panel);
            border: 1.5px solid var(--border-purple);
            border-radius: 14px;
            padding: 2rem;
            box-shadow: 0 0 28px rgba(111, 45, 189, 0.22);
        }

        .page-title {
            color: #ffffff !important;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .table-dark-purple {
            --bs-table-bg: var(--bg-card);
            --bs-table-striped-bg: #21113d;
            --bs-table-hover-bg: #29154b;
            --bs-table-border-color: var(--border-subtle);
            --bs-table-color: #ffffff;
            color: #ffffff !important;
            border-color: var(--border-subtle);
        }

        .table-dark-purple thead th {
            background-color: #2e1065;
            color: #ffffff !important;
            border-color: var(--border-purple);
            font-weight: 600;
        }

        .table-dark-purple tbody td,
        .table-dark-purple tbody th {
            color: #ffffff !important;
        }

        .btn-purple {
            background-color: var(--accent-purple);
            border-color: var(--accent-purple);
            color: #ffffff !important;
            font-weight: 500;
        }

        .btn-purple:hover,
        .btn-purple:focus {
            background-color: var(--accent-purple-hover);
            border-color: var(--accent-purple-hover);
            color: #ffffff !important;
        }

        .btn-blue {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            color: #ffffff !important;
            font-weight: 500;
        }

        .btn-blue:hover,
        .btn-blue:focus {
            background-color: var(--accent-blue-hover);
            border-color: var(--accent-blue-hover);
            color: #ffffff !important;
        }

        .btn-purple-outline {
            background-color: transparent;
            border-color: var(--accent-purple);
            color: #ffffff !important;
            font-weight: 500;
        }

        .btn-purple-outline:hover,
        .btn-purple-outline:focus {
            background-color: var(--accent-purple);
            border-color: var(--accent-purple);
            color: #ffffff !important;
        }
    </style>
</head>
<body class="dark-school-theme">

<?php include __DIR__ . "/../navbar/navbar.php"; ?>

<div class="container my-4">
    <div class="panel-shell">
        <h1 class="page-title">Catálogo de Profesores</h1>

        <div class="d-flex justify-content-end mb-3">
            <a href="<?= $base ?>/formularios/formulario/for_profesores.php" class="btn btn-purple">
                Registrar nuevo profesor
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover table-dark-purple align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Clave</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido Paterno</th>
                        <th scope="col">Apellido Materno</th>
                        <th scope="col">Email</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
<?php if (count($profesores) === 0) { ?>
                    <tr>
                        <td colspan="8" class="text-center py-3" style="color: #ffffff;">No hay profesores registrados.</td>
                    </tr>
<?php } ?>
<?php foreach ($profesores as $profesor) { ?>
                    <tr>
                        <th scope="row"><?= (int) $profesor["idprof"] ?></th>
                        <td><?= htmlspecialchars((string) $profesor["clave"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string) $profesor["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string) $profesor["apaterno"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string) $profesor["amaterno"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string) $profesor["correo"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string) $profesor["telefono"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="<?= $base ?>/formularios/modificar/mod_profesores.php?id=<?= (int) $profesor["idprof"] ?>" class="btn btn-sm btn-blue">
                                    Modificar
                                </a>
                                <a href="cru_profesores.php?baja=<?= (int) $profesor["idprof"] ?>" class="btn btn-sm btn-purple-outline" onclick="return confirm('¿Dar de baja este profesor?');">
                                    Baja
                                </a>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="<?= $base ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>