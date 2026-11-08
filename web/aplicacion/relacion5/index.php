<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once dirname(__FILE__) . "/../../scripts/librerias/validacion.php";

$barra=[
    [
        "TEXTO"=>"Inicio",
        "ENLACE"=>"/index.php",
    ],
    [
        "TEXTO"=>">"
    ],
    [
        "TEXTO"=>"Relacion 5",
        "ENLACE"=>"/aplicacion/relacion5/index.php"
    ]
];

$valores = [
    "nombre" => "",
    "contrasena" => "",
    "fechaNacimiento" => "",
    "diaCarnet" => "",
    "mesCarnet" => "",
    "anioCarnet" => "",
    "horaLevantarse" => "",
    "estado" => "",
    "estudios" => [],
    "hermanos" => 0,
    "sueldo" => 1100
];
$errores = [];
$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$correcto = false;

if ($enviado) {
    $valores["nombre"] = trim((string) ($_POST["nombre"] ?? ""));
    $valores["contrasena"] = (string) ($_POST["contrasena"] ?? "");
    $valores["fechaNacimiento"] = trim((string) ($_POST["fechaNacimiento"] ?? ""));
    $valores["diaCarnet"] = (string) ($_POST["diaCarnet"] ?? "");
    $valores["mesCarnet"] = (string) ($_POST["mesCarnet"] ?? "");
    $valores["anioCarnet"] = (string) ($_POST["anioCarnet"] ?? "");
    $valores["horaLevantarse"] = trim((string) ($_POST["horaLevantarse"] ?? ""));
    $valores["estado"] = (string) ($_POST["estado"] ?? "");
    $valores["estudios"] = is_array($_POST["estudios"] ?? null)
        ? $_POST["estudios"]
        : [];
    $valores["hermanos"] = (int) ($_POST["hermanos"] ?? 0);
    $valores["sueldo"] = (float) ($_POST["sueldo"] ?? 1100);

    $nombre = $valores["nombre"];
    if (!validaCadena($nombre, 25, "")) {
        $errores["nombre"] = "El nombre no puede superar los 25 caracteres.";
    } elseif ($nombre === "") {
        $errores["nombre"] = "El nombre es obligatorio.";
    } elseif (preg_match("/^H/i", $nombre)) {
        $errores["nombre"] = "El nombre no puede empezar por H.";
    } else {
        $valores["nombre"] = mb_strtoupper($nombre, "UTF-8");
    }

    $contrasena = $valores["contrasena"];
    $expresionContrasena = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\$_;\-<>@]).{8,15}$/";
    if (!validaExpresion($contrasena, $expresionContrasena, "")) {
        $errores["contrasena"] = 'Debe tener entre 8 y 15 caracteres, una mayúscula, una minúscula, una cifra y un carácter especial ($_-;<>@).';
    }
    $valores["contrasena"] = "";

    $fechaNacimiento = $valores["fechaNacimiento"];
    if (!validaFecha($fechaNacimiento, "")) {
        $errores["fechaNacimiento"] = "Introduce una fecha válida con formato dd/mm/aaaa.";
    } else {
        $valores["fechaNacimiento"] = $fechaNacimiento;
    }

    $diaCarnet = (int) $valores["diaCarnet"];
    $mesCarnet = (int) $valores["mesCarnet"];
    $anioCarnet = (int) $valores["anioCarnet"];
    $diaValido = validaEntero($diaCarnet, 1, 31, 1);
    $mesValido = validaEntero($mesCarnet, 1, 12, 1);
    $anioValido = validaEntero($anioCarnet, 1900, (int) date("Y"), (int) date("Y"));

    if (!$diaValido || !$mesValido || !$anioValido) {
        $errores["fechaCarnet"] = "Introduce un día, mes y año de carnet válidos.";
    } elseif (!checkdate($mesCarnet, $diaCarnet, $anioCarnet)) {
        $errores["fechaCarnet"] = "La fecha de carnet no es válida.";
    } elseif ($valores["fechaNacimiento"] !== "") {
        $nacimiento = DateTime::createFromFormat("!d/m/Y", $valores["fechaNacimiento"]);
        $carnet = DateTime::createFromFormat("!d/m/Y", sprintf("%02d/%02d/%04d", $diaCarnet, $mesCarnet, $anioCarnet));

        if (($nacimiento !== false) && ($carnet !== false)) {
            $mayoriaEdad = (clone $nacimiento)->add(new DateInterval("P18Y"));
            if ($carnet < $mayoriaEdad) {
                $errores["fechaCarnet"] = "El carnet debe ser posterior a la fecha en que cumples 18 años.";
            }
        }
    }

    $valores["diaCarnet"] = $diaCarnet;
    $valores["mesCarnet"] = $mesCarnet;
    $valores["anioCarnet"] = $anioCarnet;

    $horaLevantarse = $valores["horaLevantarse"];
    if (!validaHora($horaLevantarse, "")) {
        $errores["horaLevantarse"] = "Introduce una hora válida con formato hh:mm:ss.";
    } else {
        $valores["horaLevantarse"] = $horaLevantarse;
    }

    $estados = [1, 2, 3, 4];
    $estado = (int) $valores["estado"];
    if (!validaRango($estado, $estados) || $valores["estado"] === "") {
        $errores["estado"] = "Debes seleccionar un estado válido.";
    } else {
        $valores["estado"] = $estado;
    }

    $estudiosValidos = [0, 1, 2, 3, 4, 5];
    $estudios = array_map("intval", $valores["estudios"]);
    $valores["estudios"] = $estudios;
    if (count($estudios) === 0) {
        $errores["estudios"] = "Debes seleccionar al menos un nivel de estudios.";
    } elseif (count(array_diff($estudios, $estudiosValidos)) > 0) {
        $errores["estudios"] = "Has seleccionado un nivel de estudios no válido.";
    } elseif (in_array(0, $estudios, true) && count($estudios) > 1) {
        $errores["estudios"] = "Sin estudios no se puede combinar otra opción.";
    } else {
        $valores["estudios"] = $estudios;
    }

    $hermanos = $valores["hermanos"];
    if (!validaEntero($hermanos, 0, 20, 0)) {
        $errores["hermanos"] = "El número de hermanos debe estar entre 0 y 20.";
    }
    $valores["hermanos"] = $hermanos;

    $sueldo = $valores["sueldo"];
    if (!validaReal($sueldo, 1000, 150000, 1100)) {
        $errores["sueldo"] = "El sueldo debe estar entre 1000 y 150000 euros.";
    }
    $valores["sueldo"] = $sueldo;

    $correcto = count($errores) === 0;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo($valores, $errores, $enviado, $correcto); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera()
{}
//vista
function cuerpo(array $valores, array $errores, bool $enviado, bool $correcto)
{
?>
    <h2>Relación 5: Introducción de información</h2>
<?php if ($correcto): ?>
    <h3>Datos introducidos correctamente</h3>
    <ul>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($valores["nombre"]) ?></li>
        <li><strong>Fecha de nacimiento:</strong> <?= htmlspecialchars($valores["fechaNacimiento"]) ?></li>
        <li><strong>Fecha de carnet:</strong>
            <?= sprintf("%02d/%02d/%04d", $valores["diaCarnet"], $valores["mesCarnet"], $valores["anioCarnet"]) ?>
        </li>
        <li><strong>Hora de levantarse:</strong> <?= htmlspecialchars($valores["horaLevantarse"]) ?></li>
        <li><strong>Estado:</strong> <?= htmlspecialchars([
            1 => "Estudiante",
            2 => "En paro",
            3 => "Trabajando",
            4 => "Jubilado"
        ][$valores["estado"]]) ?></li>
        <li><strong>Estudios:</strong> <?= htmlspecialchars(implode(", ", array_map("textoEstudio", $valores["estudios"]))) ?></li>
        <li><strong>Hermanos:</strong> <?= $valores["hermanos"] ?></li>
        <li><strong>Sueldo:</strong> <?= number_format($valores["sueldo"], 2, ",", ".") ?> €</li>
    </ul>
<?php else: ?>
    <?php if ($enviado && count($errores) > 0): ?>
        <div class="errores">
            <h3>Corrige los siguientes errores:</h3>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
        <p>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" maxlength="25"
                value="<?= htmlspecialchars($valores["nombre"]) ?>">
        </p>
        <p>
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" maxlength="15">
        </p>
        <p>
            <label for="fechaNacimiento">Fecha de nacimiento (dd/mm/aaaa):</label>
            <input type="text" id="fechaNacimiento" name="fechaNacimiento"
                value="<?= htmlspecialchars($valores["fechaNacimiento"]) ?>">
        </p>
        <p>
            <span>Fecha de carnet:</span>
            <label for="diaCarnet">Día</label>
            <input type="number" id="diaCarnet" name="diaCarnet"
                value="<?= htmlspecialchars((string) $valores["diaCarnet"]) ?>">
            <label for="mesCarnet">Mes</label>
            <input type="number" id="mesCarnet" name="mesCarnet"
                value="<?= htmlspecialchars((string) $valores["mesCarnet"]) ?>">
            <label for="anioCarnet">Año</label>
            <input type="number" id="anioCarnet" name="anioCarnet"
                value="<?= htmlspecialchars((string) $valores["anioCarnet"]) ?>">
        </p>
        <p>
            <label for="horaLevantarse">Hora de levantarse (hh:mm:ss):</label>
            <input type="text" id="horaLevantarse" name="horaLevantarse"
                value="<?= htmlspecialchars($valores["horaLevantarse"]) ?>">
        </p>
        <fieldset>
            <legend>Estado</legend>
            <?php foreach ([1 => "Estudiante", 2 => "En paro", 3 => "Trabajando", 4 => "Jubilado", 5 => "Incorrecta"] as $codigo => $texto): ?>
                <label>
                    <input type="radio" name="estado" value="<?= $codigo ?>"
                        <?= ((string) $valores["estado"] === (string) $codigo) ? "checked" : "" ?>>
                    <?= $codigo ?> - <?= $texto ?>
                </label><br>
            <?php endforeach; ?>
        </fieldset>
        <fieldset>
            <legend>Estudios</legend>
            <?php foreach ([0 => "Sin estudios", 1 => "Primaria", 2 => "Secundaria", 3 => "Bachillerato", 4 => "Ciclo formativo", 5 => "Universitarios", 6 => "Incorrecta"] as $codigo => $texto): ?>
                <label>
                    <input type="checkbox" name="estudios[]" value="<?= $codigo ?>"
                        <?= in_array($codigo, $valores["estudios"], true) ? "checked" : "" ?>>
                    <?= $codigo ?> - <?= $texto ?>
                </label><br>
            <?php endforeach; ?>
        </fieldset>
        <p>
            <label for="hermanos">Hermanos:</label>
            <input type="number" id="hermanos" name="hermanos"
                value="<?= htmlspecialchars((string) $valores["hermanos"]) ?>">
        </p>
        <p>
            <label for="sueldo">Sueldo:</label>
            <input type="number" id="sueldo" name="sueldo" step="0.01"
                value="<?= htmlspecialchars((string) $valores["sueldo"]) ?>"> €
        </p>
        <p><button type="submit">Enviar</button></p>
    </form>
<?php endif; ?>
<?php
}

function textoEstudio(int $codigo): string
{
    return [
        0 => "Sin estudios",
        1 => "Primaria",
        2 => "Secundaria",
        3 => "Bachillerato",
        4 => "Ciclo formativo",
        5 => "Universitarios"
    ][$codigo];
}