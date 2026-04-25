<?php
require_once 'auth.php';

$page_title = "Editar Paciente";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lógica de actualización
    $id = $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $cedula = trim($_POST['cedula']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $estado = $_POST['estado'];

    try {
        // Verificar si la cédula o email ya existen en otro paciente
        $stmt = $conn->prepare("SELECT * FROM pacientes WHERE (cedula = ? OR email = ?) AND id != ?");
        $stmt->execute([$cedula, $email, $id]);
        if ($stmt->fetch()) {
            $_SESSION['error_message'] = "La cédula o el email ya están registrados para otro paciente.";
            header("Location: edit_paciente.php?id=" . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE pacientes SET nombre = ?, cedula = ?, email = ?, telefono = ?, estado = ? WHERE id = ?");
        $stmt->execute([$nombre, $cedula, $email, $telefono, $estado, $id]);

        $_SESSION['success_message'] = "Paciente actualizado correctamente.";
        header("Location: pacientes.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error al actualizar el paciente: " . $e->getMessage();
        header("Location: edit_paciente.php?id=" . $id);
        exit();
    }
}

if (!isset($_GET['id'])) {
    header("Location: pacientes.php");
    exit();
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$id]);
    $paciente = $stmt->fetch();

    if (!$paciente) {
        $_SESSION['error_message'] = "Paciente no encontrado.";
        header("Location: pacientes.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Error al obtener datos del paciente: " . $e->getMessage();
    header("Location: pacientes.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_styles.css">
</head>
<body>
    <div class="sidebar">
        <!-- ... tu sidebar ... -->
    </div>

    <div class="main-content">
        <div class="container mt-4">
            <h2 class="h3 mb-4">Editar Paciente</h2>

            <div class="card shadow">
                <div class="card-body">
                    <form action="edit_paciente.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($paciente['id']); ?>">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($paciente['nombre']); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cedula" class="form-label">Cédula</label>
                                <input type="text" class="form-control" id="cedula" name="cedula" value="<?php echo htmlspecialchars($paciente['cedula']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($paciente['email']); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($paciente['telefono']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    <option value="Activo" <?php echo ($paciente['estado'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                                    <option value="Inactivo" <?php echo ($paciente['estado'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="pacientes.php" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>