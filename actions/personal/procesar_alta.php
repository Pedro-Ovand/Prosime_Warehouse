<?php
session_start();
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/personal.php");
    exit();
}

$tipo_alta = $_POST['tipo_alta'] ?? 'EMPLEADO';
$accion_form = $_POST['accion_form'] ?? 'NUEVO';
$registro_id = $_POST['registro_id'] ?? null;
$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

try {
    $db = new Database();
    $conn = $db->getConnection();

    if ($tipo_alta === 'EMPLEADO') {
        $first_name = trim($_POST['first_name']);
        $paternal_last_name = trim($_POST['paternal_last_name']);
        $maternal_last_name = trim($_POST['maternal_last_name']);
        $position = trim($_POST['position']);
        $status = ($_POST['status_emp'] === 'ACTIVO') ? 1 : 0;

        if ($accion_form === 'NUEVO') {
            $stmt = $conn->prepare("INSERT INTO employees (first_name, paternal_last_name, maternal_last_name, position, is_active) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $position]);
            $_SESSION['mensaje_exito'] = "Empleado registrado con éxito.";
        } else {
            $stmt = $conn->prepare("UPDATE employees SET first_name = ?, paternal_last_name = ?, maternal_last_name = ?, position = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $position, $status, $registro_id]);
            $_SESSION['mensaje_exito'] = "Datos de empleado actualizados.";
        }

    } elseif ($tipo_alta === 'CONTRATISTA') {
        $first_name = trim($_POST['c_first_name']);
        $paternal_last_name = trim($_POST['c_paternal_last_name']);
        $maternal_last_name = trim($_POST['c_maternal_last_name']);
        $company_name = trim($_POST['company_name']);
        $status = ($_POST['status_con'] === 'ACTIVO') ? 1 : 0;

        if ($accion_form === 'NUEVO') {
            $stmt = $conn->prepare("INSERT INTO contractors (first_name, paternal_last_name, maternal_last_name, company_name, is_active) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $company_name]);
            $_SESSION['mensaje_exito'] = "Contratista externo registrado con éxito.";
        } else {
            $stmt = $conn->prepare("UPDATE contractors SET first_name = ?, paternal_last_name = ?, maternal_last_name = ?, company_name = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $company_name, $status, $registro_id]);
            $_SESSION['mensaje_exito'] = "Datos de contratista actualizados.";
        }

    } elseif ($tipo_alta === 'USUARIO') {
        $first_name = trim($_POST['u_first_name']);
        $paternal_last_name = trim($_POST['u_paternal_last_name']);
        $maternal_last_name = trim($_POST['u_maternal_last_name']);
        $username = trim($_POST['username']);
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'];
        
        // REGLA: Si no es SUPER_ADMIN y trata de mandar un rol de SUPER_ADMIN por inyección de código, lo bloqueamos.
        if ($rol_actual !== 'SUPER_ADMIN' && $role === 'SUPER_ADMIN') {
            $_SESSION['mensaje_error'] = "Brecha de seguridad: No tienes permisos para crear Super Administradores.";
            header("Location: ../../views/personal.php");
            exit();
        }

        // REGLA DE BLOQUEO: Si nos enviaron el estatus (SUPER_ADMIN lo hace), lo usamos. 
        // Si no (porque ADMIN lo tiene disabled), consultamos el viejo para no alterarlo por accidente.
        $status = 1;
        if (isset($_POST['status_usu'])) {
            $status = ($_POST['status_usu'] === 'ACTIVO') ? 1 : 0;
        } else if ($accion_form === 'EDITAR') {
            $stmtStatus = $conn->prepare("SELECT is_active FROM users WHERE id = ?");
            $stmtStatus->execute([$registro_id]);
            $status = $stmtStatus->fetchColumn();
        }

        if ($accion_form === 'NUEVO') {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            // 🛡️ CORRECCIÓN: 6 signos de interrogación para las 6 columnas variables, más el "1" duro de is_active
            $stmt = $conn->prepare("INSERT INTO users (first_name, paternal_last_name, maternal_last_name, email, password, role, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $username, $hashed_password, $role]);
            $_SESSION['mensaje_exito'] = "Usuario de sistema creado con éxito.";
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                // 🛡️ CORRECCIÓN: Agregar los nombres al UPDATE
                $stmt = $conn->prepare("UPDATE users SET first_name = ?, paternal_last_name = ?, maternal_last_name = ?, email = ?, password = ?, role = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $username, $hashed_password, $role, $status, $registro_id]);
            } else {
                // 🛡️ CORRECCIÓN: Agregar los nombres al UPDATE cuando no cambian contraseña
                $stmt = $conn->prepare("UPDATE users SET first_name = ?, paternal_last_name = ?, maternal_last_name = ?, email = ?, role = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$first_name, $paternal_last_name, $maternal_last_name, $username, $role, $status, $registro_id]);
            }
            $_SESSION['mensaje_exito'] = "Credenciales de usuario actualizadas.";
        }
    }

    header("Location: ../../views/personal.php");
    exit();

} catch (PDOException $e) {
    error_log("Error procesando alta/modificación: " . $e->getMessage());
    $_SESSION['mensaje_error'] = "Hubo un problema al procesar el registro. Intente nuevamente.";
    header("Location: ../../views/personal.php");
    exit();
}