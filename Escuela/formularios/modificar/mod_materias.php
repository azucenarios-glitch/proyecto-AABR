<?php

require_once __DIR__ . "/../../config/conexion.php";
requerirRol(['ADMINISTRADOR']);

$mensaje = "";
$error = "";
$materia = null;

// Detección dinámica de columnas en `materias`
$cols = [];
$resCols = $conexion->query("SHOW COLUMNS FROM materias");
while ($rowCol = $resCols->fetch_assoc()) {
    $cols[] = $rowCol["Field"];
}

$colId = in_array("ID_MATERIAS", $cols, true)
    ? "ID_MATERIAS"
    : (in_array("ID_MATERIA", $cols, true) ? "ID_MATERIA" : ($cols[0] ?? "ID_MATERIAS"));

$colClave = in_array("CLAVE_MATERIA", $cols, true) ? "CLAVE_MATERIA" : "CLAVE";
$colNombre = in_array("NOMBRE_MATERIA", $cols, true) ? "NOMBRE_MATERIA" : "NOMBRE";
$colCreditos = in_array("CREDITOS", $cols, true) ? "CREDITOS" : null;
$colEstatus = in_array("ESTATUS", $cols, true)
    ? "ESTATUS"
    : (in_array("STATUS", $cols, true) ? "STATUS" : null);

if (isset($_POST["actualizar"])) {
    $id            = (int) ($_POST["id"] ?? 0);
    $clavemateria  = trim($_POST["clavemateria"] ?? "");
    $nombremateria = trim($_POST["nombremateria"] ?? "");
    $creditos      = trim($_POST["creditos"] ?? "");
    $estatus       = $_POST["estatus"] ?? "ALTA";

    try {
        $setPartes = ["`{$colClave}` = ?", "`{$colNombre}` = ?"];
        $tipos = "ss";
        $params = [$clavemateria, $nombremateria];

        if ($colCreditos !== null) {
            $setPartes[] = "`{$colCreditos}` = ?";
            $tipos .= "s";
            $params[] = $creditos;
        }
        if ($colEstatus !== null) {
            $setPartes[] = "`{$colEstatus}` = ?";
            $tipos .= "s";
            $params[] = $estatus;
        }

        $tipos .= "i";
        $params[] = $id;

        $sql = "UPDATE materias SET " . implode(", ", $setPartes) . " WHERE `{$colId}` = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $stmt->close();
        $mensaje = "Materia actualizada correctamente.";
    } catch (mysqli_sql_exception $e) {
        $error = "Ocurrió un error al actualizar: " . $e->getMessage();
    }
}

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];

    $stmt = $conexion->prepare("SELECT * FROM materias WHERE `{$colId}` = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $materia = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
}

$listaMaterias = null;

if ($materia === null) {
    $listaMaterias = $conexion->query("SELECT * FROM materias ORDER BY `{$colId}` DESC");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Materias</title>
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

        .form-shell {
            background-color: var(--bg-panel);
            border: 1.5px solid var(--border-purple);
            border-radius: 14px;
            box-shadow: 0 0 28px rgba(111, 45, 189, 0.22);
            overflow: hidden;
        }

        .form-header {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-subtle);
            color: #ffffff;
            text-align: center;
            padding: 1.25rem 1rem;
        }

        .form-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
            color: #ffffff;
        }

        .form-body {
            padding: 1.75rem;
        }

        .form-label {
            color: #ffffff !important;
            font-size: 0.92rem;
        }

        .form-control,
        .form-select,
        .form-select option {
            background-color: var(--bg-main);
            border: 1px solid var(--border-subtle);
            color: #ffffff !important;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-main);
            border-color: var(--accent-purple);
            color: #ffffff !important;
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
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

        .form-links a {
            color: #ffffff;
            text-decoration: none;
        }

        .form-links a:hover {
            color: #e9d5ff;
            text-decoration: underline;
        }
    </style>
</head>
<body class="dark-school-theme">

<?php include __DIR__ . "/../../navbar/navbar.php"; ?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card form-shell">
                <div class="form-header">
                    <h2>Modificar Materias</h2>
                </div>

                <div class="form-body">
                    <?php if ($mensaje !== "") { ?>
                        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
                    <?php } ?>

                    <?php if ($error !== "") { ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php } ?>

                    <?php if ($materia !== null) {
                        $valClave = $materia[$colClave] ?? "";
                        $valNombre = $materia[$colNombre] ?? "";
                        $valCreditos = ($colCreditos !== null) ? ($materia[$colCreditos] ?? "") : "";
                        $valEstatus = ($colEstatus !== null) ? ($materia[$colEstatus] ?? "ALTA") : "ALTA";
                    ?>

                        <form method="POST">
                            <input type="hidden" name="id" value="<?= (int) ($materia[$colId] ?? 0) ?>">

                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <label class="form-label">Clave de la materia</label>
                                    <input type="text" name="clavemateria" class="form-control" maxlength="15" required
                                           value="<?= htmlspecialchars((string) $valClave) ?>">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Nombre de la materia</label>
                                    <input type="text" name="nombremateria" class="form-control" maxlength="50" required
                                           value="<?= htmlspecialchars((string) $valNombre) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Créditos</label>
                                    <input type="text" name="creditos" class="form-control" maxlength="5" required
                                           value="<?= htmlspecialchars((string) $valCreditos) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Estatus</label>
                                    <select name="estatus" class="form-select">
                                        <option value="ALTA" <?= $valEstatus === "ALTA" ? "selected" : "" ?>>ALTA</option>
                                        <option value="BAJA" <?= $valEstatus === "BAJA" ? "selected" : "" ?>>BAJA</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="actualizar" class="btn btn-purple">Guardar cambios</button>
                                <a href="<?= $base ?>/cruds/cru_materias.php" class="btn btn-purple-outline">Cancelar</a>
                            </div>
                        </form>

                    <?php } else { ?>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-dark-purple align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Clave</th>
                                        <th>Nombre</th>
                                        <th>Créditos</th>
                                        <th>Estatus</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($listaMaterias && $listaMaterias->num_rows > 0) { ?>
                                        <?php while ($fila = $listaMaterias->fetch_assoc()) {
                                            $rowId = (int) ($fila[$colId] ?? 0);
                                            $rowClave = $fila[$colClave] ?? "";
                                            $rowNombre = $fila[$colNombre] ?? "";
                                            $rowCreditos = ($colCreditos !== null) ? ($fila[$colCreditos] ?? "") : "";
                                            $rowEstatus = ($colEstatus !== null) ? ($fila[$colEstatus] ?? "") : "";
                                        ?>
                                            <tr>
                                                <td><?= $rowId ?></td>
                                                <td><?= htmlspecialchars((string) $rowClave) ?></td>
                                                <td><?= htmlspecialchars((string) $rowNombre) ?></td>
                                                <td><?= htmlspecialchars((string) $rowCreditos) ?></td>
                                                <td><?= htmlspecialchars((string) $rowEstatus) ?></td>
                                                <td><a href="?id=<?= $rowId ?>" class="btn btn-sm btn-blue">Editar</a></td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-3" style="color: #ffffff;">No hay materias registradas todavía.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    <?php } ?>

                    <div class="text-center mt-4 form-links">
                        <a href="<?= $base ?>/formularios/formulario/for_materias.php">Registrar nueva materia</a>
                        <span class="mx-2">|</span>
                        <a href="<?= $base ?>/cruds/cru_materias.php">Ir al catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= $base ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>