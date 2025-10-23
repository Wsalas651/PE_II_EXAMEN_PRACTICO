<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_SESSION['id_empresa_actual'])) {
    header('Location: dashboard.php');
    exit();
}

$pageStyles = ['css/modules.css']; // invoca los estilos del módulo
require_once 'includes/db_connection.php';
require_once 'includes/header.php';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_came'])) {
    $id_empresa = $_SESSION['id_empresa_actual'];
    
    // Preparar arrays para cada tipo de acción
    $acciones_c = [];
    $acciones_a = [];
    $acciones_m = [];
    $acciones_e = [];
    
    // Recopilar acciones C (Corregir debilidades)
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($_POST["accion_c_$i"])) {
            $acciones_c[] = $_POST["accion_c_$i"];
        }
    }
    
    // Recopilar acciones A (Afrontar amenazas)
    for ($i = 5; $i <= 8; $i++) {
        if (!empty($_POST["accion_a_$i"])) {
            $acciones_a[] = $_POST["accion_a_$i"];
        }
    }
    
    // Recopilar acciones M (Mantener fortalezas)
    for ($i = 9; $i <= 12; $i++) {
        if (!empty($_POST["accion_m_$i"])) {
            $acciones_m[] = $_POST["accion_m_$i"];
        }
    }
    
    // Recopilar acciones E (Explotar oportunidades)
    for ($i = 13; $i <= 16; $i++) {
        if (!empty($_POST["accion_e_$i"])) {
            $acciones_e[] = $_POST["accion_e_$i"];
        }
    }
    
    // Convertir arrays a JSON para almacenamiento
    $json_c = json_encode($acciones_c, JSON_UNESCAPED_UNICODE);
    $json_a = json_encode($acciones_a, JSON_UNESCAPED_UNICODE);
    $json_m = json_encode($acciones_m, JSON_UNESCAPED_UNICODE);
    $json_e = json_encode($acciones_e, JSON_UNESCAPED_UNICODE);
    
    // Verificar si ya existe un registro para esta empresa
    $check_sql = "SELECT id FROM matriz_came WHERE id_empresa = ?";
    $check_stmt = $mysqli->prepare($check_sql);
    $check_stmt->bind_param("i", $id_empresa);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // Actualizar registro existente
        $row = $check_result->fetch_assoc();
        $id_came = $row['id'];
        
        $update_sql = "UPDATE matriz_came SET 
                      acciones_c = ?, 
                      acciones_a = ?, 
                      acciones_m = ?, 
                      acciones_e = ?, 
                      fecha_actualizacion = NOW() 
                      WHERE id = ?";
        
        $update_stmt = $mysqli->prepare($update_sql);
        $update_stmt->bind_param("ssssi", $json_c, $json_a, $json_m, $json_e, $id_came);
        
        if ($update_stmt->execute()) {
            $mensaje = "Matriz CAME actualizada correctamente.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar la matriz CAME: " . $mysqli->error;
            $tipo_mensaje = "danger";
        }
        
        $update_stmt->close();
    } else {
        // Insertar nuevo registro
        $insert_sql = "INSERT INTO matriz_came (id_empresa, acciones_c, acciones_a, acciones_m, acciones_e, fecha_creacion) 
                      VALUES (?, ?, ?, ?, ?, NOW())";
        
        $insert_stmt = $mysqli->prepare($insert_sql);
        $insert_stmt->bind_param("issss", $id_empresa, $json_c, $json_a, $json_m, $json_e);
        
        if ($insert_stmt->execute()) {
            $mensaje = "Matriz CAME guardada correctamente.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al guardar la matriz CAME: " . $mysqli->error;
            $tipo_mensaje = "danger";
        }
        
        $insert_stmt->close();
    }
    
    $check_stmt->close();
}

// Cargar datos existentes si los hay
$acciones_c = [];
$acciones_a = [];
$acciones_m = [];
$acciones_e = [];

$id_empresa = $_SESSION['id_empresa_actual'];
$load_sql = "SELECT * FROM matriz_came WHERE id_empresa = ?";
$load_stmt = $mysqli->prepare($load_sql);
$load_stmt->bind_param("i", $id_empresa);
$load_stmt->execute();
$result = $load_stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $acciones_c = json_decode($row['acciones_c'], true) ?: [];
    $acciones_a = json_decode($row['acciones_a'], true) ?: [];
    $acciones_m = json_decode($row['acciones_m'], true) ?: [];
    $acciones_e = json_decode($row['acciones_e'], true) ?: [];
}
$load_stmt->close();
?>

<section class="module">
    <h2 class="titulo-seccion">11. MATRIZ CAME</h2>
    
    <?php if (isset($mensaje)): ?>
    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
        <?php echo $mensaje; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <div class="explanation-box p-4 mb-5">
        <p>A continuación y para finalizar de elaborar un Plan Estratégico, además de tener identificada la estrategia es necesario determinar acciones que permitan corregir las debilidades, afrontar las amenazas, mantener las fortalezas y explotar las oportunidades.</p>
        
        <p>Reflexione y anote acciones a llevar a cabo teniendo en cuenta que estas acciones deben favorecer la ejecución exitosa de la estrategia general identificada.</p>
    </div>
    
    <form method="POST" action="">
        <div class="form-card mb-4">
            <div class="form-header">
                <h3 class="mb-0">Matriz CAME</h3>
            </div>
            <div class="module-content">
                <div class="table-responsive">
                    <table class="came-table" aria-label="Matriz CAME">
                        <!-- Bloque C -->
                        <tr>
                            <td class="came-letter" rowspan="5">C</td>
                            <th class="came-head-small">Acciones</th>
                            <th class="came-head">Corregir las debilidades</th>
                        </tr>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <tr>
                            <td class="came-num"><?php echo $i; ?></td>
                            <td>
                                <input type="text" name="accion_c_<?php echo $i; ?>" class="form-control came-input"
                                       value="<?php echo isset($acciones_c[$i-1]) ? htmlspecialchars($acciones_c[$i-1]) : ''; ?>" />
                            </td>
                        </tr>
                        <?php endfor; ?>

                        <!-- Bloque A -->
                        <tr>
                            <td class="came-letter" rowspan="5">A</td>
                            <th class="came-head" colspan="2">Afrontar las amenazas</th>
                        </tr>
                        <?php for ($i = 5; $i <= 8; $i++): ?>
                        <tr>
                            <td class="came-num"><?php echo $i; ?></td>
                            <td>
                                <input type="text" name="accion_a_<?php echo $i; ?>" class="form-control came-input"
                                       value="<?php echo isset($acciones_a[$i-5]) ? htmlspecialchars($acciones_a[$i-5]) : ''; ?>" />
                            </td>
                        </tr>
                        <?php endfor; ?>

                        <!-- Bloque M -->
                        <tr>
                            <td class="came-letter" rowspan="5">M</td>
                            <th class="came-head" colspan="2">Mantener las fortalezas</th>
                        </tr>
                        <?php for ($i = 9; $i <= 12; $i++): ?>
                        <tr>
                            <td class="came-num"><?php echo $i; ?></td>
                            <td>
                                <input type="text" name="accion_m_<?php echo $i; ?>" class="form-control came-input"
                                       value="<?php echo isset($acciones_m[$i-9]) ? htmlspecialchars($acciones_m[$i-9]) : ''; ?>" />
                            </td>
                        </tr>
                        <?php endfor; ?>

                        <!-- Bloque E -->
                        <tr>
                            <td class="came-letter" rowspan="5">E</td>
                            <th class="came-head" colspan="2">Explotar las oportunidades</th>
                        </tr>
                        <?php for ($i = 13; $i <= 16; $i++): ?>
                        <tr>
                            <td class="came-num"><?php echo $i; ?></td>
                            <td>
                                <input type="text" name="accion_e_<?php echo $i; ?>" class="form-control came-input"
                                       value="<?php echo isset($acciones_e[$i-13]) ? htmlspecialchars($acciones_e[$i-13]) : ''; ?>" />
                            </td>
                        </tr>
                        <?php endfor; ?>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" name="guardar_came" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i> Guardar Matriz CAME
                    </button>
                </div>
            </div>
        </div>
    </form>
    
    <div class="d-flex justify-content-between mt-4">
        <a href="fuerzas_port.php" class="btn btn-nav">&laquo; Las 5 Fuerzas de Porter</a>
        <a href="dashboard.php" class="btn btn-nav-outline">Volver al Índice</a>
        <a href="resumen_plan.php" class="btn btn-save">Siguiente: Resumen del Plan &raquo;</a>
    </div>
</section>

<style>
    /* Tabla CAME inspirada en modules.css */
    .came-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid rgba(15,47,70,.12);
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        background: #ffffff;
    }
    .came-table th,
    .came-table td { border: 1px solid #3a8592; }

    .came-head {
        background: #1f9fac; /* turquesa principal */
        color: #fff;
        padding: 10px 12px;
        font-weight: 700;
        text-align: center;
    }
    .came-head-small {
        background: #1f9fac;
        color: #fff;
        padding: 10px 12px;
        font-weight: 700;
        text-align: center;
        width: 140px;
    }

    .came-letter {
        background: #1f9fac;
        color: #fff;
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        min-width: 80px;
    }
    .came-num {
        background: #e3f2f6; /* celeste claro para numeración */
        width: 80px;
        text-align: center;
        font-weight: 600;
        color: #2a5b65;
    }
    .came-input { height: 36px; }

    /* Integra márgenes y contenedor con modules.css */
    .form-card { margin-top: 10px; }
    .form-header h3 { color: #e9f5ef; }
</style>

<?php
require_once 'includes/footer.php';
$mysqli->close();
?>