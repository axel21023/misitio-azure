<?php
require 'conexion.php';
session_start();

$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

$registros = $conn->query("SELECT * FROM registros ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page - Registro BD</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background-color: #ffffff;
        }
        main { flex: 1 0 auto; }
        .hero-banner {
            background: linear-gradient(90deg, #1677b8 0%, #0097a7 100%);
            color: #ffffff;
            padding: 42px 20px;
            text-align: center;
            position: relative;
        }
        .hero-banner h4 { margin: 0 0 10px 0; font-weight: 400; }
        .hero-banner p { margin: 0; font-size: 1.05rem; opacity: 0.95; }
        .toast-alert {
            position: fixed;
            top: 90px;
            right: 24px;
            background-color: #43a047;
            color: #fff;
            padding: 14px 22px;
            border-radius: 3px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 999;
            font-size: 0.95rem;
        }
        .card-panel-custom {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            padding: 24px;
            margin-top: 32px;
        }
        .btn-guardar {
            background-color: #009688 !important;
            width: 100%;
            margin-top: 12px;
        }
        .action-btn {
            display: block;
            width: 38px;
            height: 28px;
            line-height: 28px;
            text-align: center;
            color: #fff;
            border-radius: 2px;
            margin-bottom: 4px;
            border: none;
            cursor: pointer;
        }
        .btn-mail { background-color: #43a047; }
        .btn-edit { background-color: #fb8c00; }
        .btn-del  { background-color: #e53935; }
        footer.page-footer {
            background-color: #00897b;
            padding: 14px 0;
            text-align: center;
            color: #e0f2f1;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<?php if ($toast): ?>
    <div class="toast-alert" id="toastBox"><?= htmlspecialchars($toast) ?></div>
<?php endif; ?>

<header class="hero-banner">
    <h4>Plataforma de Registro e Información</h4>
    <p>Almacenamiento en Base de Datos y Envío de Correos</p>
</header>

<main class="container">
    <div class="row">
        <!-- Columna Izquierda: Registro -->
        <div class="col s12 m5">
            <div class="card-panel-custom">
                <h6 style="color:#00897b; font-weight:600; display:flex; align-items:center; gap:8px;">
                    <i class="material-icons">person_add</i> Registro
                </h6>
                <form action="acciones.php" method="POST">
                    <input type="hidden" name="accion" value="guardar">
                    <div class="input-field">
                        <i class="material-icons prefix" style="color:#455a64;">account_circle</i>
                        <input id="nombre" name="nombre" type="text" placeholder="Nombre Completo" required>
                    </div>
                    <div class="input-field">
                        <i class="material-icons prefix" style="color:#455a64;">email</i>
                        <input id="correo" name="correo" type="email" placeholder="Correo Electrónico" required>
                    </div>
                    <div class="input-field">
                        <i class="material-icons prefix" style="color:#455a64;">phone</i>
                        <input id="telefono" name="telefono" type="text" placeholder="Teléfono" required>
                    </div>
                    <button type="submit" class="btn waves-effect waves-light btn-guardar">
                        GUARDAR <i class="material-icons right">send</i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Columna Derecha: Datos Almacenados -->
        <div class="col s12 m7">
            <div class="card-panel-custom">
                <h6 style="color:#00897b; font-weight:600; display:flex; align-items:center; gap:8px;">
                    <i class="material-icons">list</i> Datos Almacenados (BD)
                </h6>
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $registros->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['correo']) ?></td>
                            <td><?= htmlspecialchars($row['telefono']) ?></td>
                            <td>
                                <button type="button" class="action-btn btn-mail modal-trigger" href="#modalCorreo"
                                    onclick="abrirCorreo('<?= htmlspecialchars($row['correo'], ENT_QUOTES) ?>')" title="Enviar correo">
                                    <i class="material-icons tiny">mail</i>
                                </button>
                                <button type="button" class="action-btn btn-edit modal-trigger" href="#modalEditar"
                                    onclick="abrirEditar(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['correo'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['telefono'], ENT_QUOTES) ?>')" title="Editar">
                                    <i class="material-icons tiny">edit</i>
                                </button>
                                <a class="action-btn btn-del" href="acciones.php?eliminar=<?= $row['id'] ?>"
                                    onclick="return confirm('¿Eliminar este registro?')" title="Eliminar">
                                    <i class="material-icons tiny">delete</i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal Enviar Correo -->
<div id="modalCorreo" class="modal">
    <form action="acciones.php" method="POST">
        <div class="modal-content">
            <h5>Enviar Correo</h5>
            <input type="hidden" name="accion" value="enviar_correo">
            <div class="input-field">
                <input id="correo_destino" name="correo_destino" type="email" required readonly>
                <label for="correo_destino" class="active">Para</label>
            </div>
            <div class="input-field">
                <input id="asunto" name="asunto" type="text" required>
                <label for="asunto">Asunto</label>
            </div>
            <div class="input-field">
                <textarea id="mensaje" name="mensaje" class="materialize-textarea" required></textarea>
                <label for="mensaje">Mensaje</label>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn teal">Enviar</button>
        </div>
    </form>
</div>

<!-- Modal Editar -->
<div id="modalEditar" class="modal">
    <form action="acciones.php" method="POST">
        <div class="modal-content">
            <h5>Editar Registro</h5>
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" id="edit_id" name="id">
            <div class="input-field">
                <input id="edit_nombre" name="nombre" type="text" required>
                <label for="edit_nombre" class="active">Nombre Completo</label>
            </div>
            <div class="input-field">
                <input id="edit_correo" name="correo" type="email" required>
                <label for="edit_correo" class="active">Correo Electrónico</label>
            </div>
            <div class="input-field">
                <input id="edit_telefono" name="telefono" type="text" required>
                <label for="edit_telefono" class="active">Teléfono</label>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn orange">Actualizar</button>
        </div>
    </form>
</div>

<footer class="page-footer">
    © 2026 Ubuntu Apache - MySQL &amp; PHPMailer
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.Modal.init(document.querySelectorAll('.modal'));
        const toast = document.getElementById('toastBox');
        if (toast) {
            setTimeout(() => toast.style.display = 'none', 4000);
        }
    });

    function abrirCorreo(correo) {
        document.getElementById('correo_destino').value = correo;
    }

    function abrirEditar(id, nombre, correo, telefono) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_correo').value = correo;
        document.getElementById('edit_telefono').value = telefono;
        M.updateTextFields();
    }
</script>
</body>
</html>
