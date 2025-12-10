<?php
include("../config/db.php");

// ==============================
// 1. Datos base

// ADMIN
$passAdmin = password_hash("admin123", PASSWORD_DEFAULT);
$sqlAdmin = "INSERT INTO admin (nombre, usuario, password) VALUES ('Administrador', 'admin', '$passAdmin')";
$conexion->query($sqlAdmin);
echo "✔ Administrador creado (User: admin / Pass: admin123)<br>";

$especialidad = [
    "Cardiología",
    "Pediatría",
    "Nefrología",
    "Dermatología",
    "Otorrinonaringología"
];

$estado_civil = [
    "Soltero/a",
    "Casado/a",
    "Divorciado/a",
    "Viudo/a"
];

$pais = ["Argentina", "Uruguay", "Chile"];

$provincia = [
    ["Buenos Aires", 1],
    ["Córdoba", 1],
    ["Mendoza", 1],
    ["San Juan", 1], // Agregué San Juan ;)
    ["Montevideo", 2],
    ["Santiago", 3]
];

$medico = [
    [
        "nombre" => "Dr. Juan Pérez",
        "email" => "juan@example.com",
        "telefono" => "2644728392",
        "id_pais" => 1,
        "id_provincia" => 4, // San Juan
        "id_estado_civil" => 1,
        "id_especialidad" => 1,
        "password" => password_hash("juan1234", PASSWORD_DEFAULT)
    ],
    [
        "nombre" => "Dra. Ana Gómez",
        "email" => "ana@example.com",
        "telefono" => "264728392",
        "id_pais" => 1,
        "id_provincia" => 2,
        "id_estado_civil" => 2,
        "id_especialidad" => 2,
        "password" => password_hash("ana1234", PASSWORD_DEFAULT)
    ]
];

// AHORA LOS PACIENTES TIENEN PASSWORD
$paciente = [
    [
        "nombre" => "María López",
        "email" => "maria@example.com",
        "telefono" => "123456789",
        "id_estado_civil" => 1,
        "password" => password_hash("paciente123", PASSWORD_DEFAULT)
    ],
    [
        "nombre" => "Carlos Pérez",
        "email" => "carlos@example.com",
        "telefono" => "987654321",
        "id_estado_civil" => 2,
        "password" => password_hash("paciente123", PASSWORD_DEFAULT)
    ],
    [
        "nombre" => "Lucía Fernández",
        "email" => "lucia@example.com",
        "telefono" => "351789654",
        "id_estado_civil" => 3,
        "password" => password_hash("paciente123", PASSWORD_DEFAULT)
    ]
];

// Datos Turnos
$turno = [
    [
        "fecha" => "2025-01-15",
        "hora" => "09:00:00",
        "id_medico" => 1,
        "id_paciente" => 1
    ],
    [
        "fecha" => "2025-01-16",
        "hora" => "11:30:00",
        "id_medico" => 2,
        "id_paciente" => 2
    ],
    [
        "fecha" => "2025-01-17",
        "hora" => "14:00:00",
        "id_medico" => 1,
        "id_paciente" => 3
    ]
];

// ==============================
// INSERTAR DATOS (Corregido los nombres de variables plural/singular)

echo "<h3>Cargando datos auxiliares...</h3>";

foreach ($especialidad as $e) {
    $conexion->query("INSERT INTO Especialidad (nombre) VALUES ('$e')");
}
foreach ($estado_civil as $ec) {
    $conexion->query("INSERT INTO Estado_civil (nombre) VALUES ('$ec')");
}
foreach ($pais as $p) {
    $conexion->query("INSERT INTO Pais (nombre) VALUES ('$p')");
}
foreach ($provincia as $prov) {
    $conexion->query("INSERT INTO Provincia (nombre, id_pais) VALUES ('$prov[0]', $prov[1])");
}

echo "<h3>Cargando Médicos...</h3>";
foreach ($medico as $m) {
    $sql = "INSERT INTO Medico (nombre, email, telefono, id_pais, id_provincia, id_estado_civil, id_especialidad, password)
            VALUES ('{$m['nombre']}', '{$m['email']}', '{$m['telefono']}', {$m['id_pais']}, {$m['id_provincia']}, {$m['id_estado_civil']}, {$m['id_especialidad']}, '{$m['password']}')";
    $conexion->query($sql);
}

echo "<h3>Cargando Pacientes...</h3>";
// CORREGIDO: Usamos $paciente en el foreach, no $pacientes
foreach ($paciente as $p) {
    $sql = "INSERT INTO paciente (nombre, email, telefono, id_estado_civil, password)
            VALUES ('{$p['nombre']}', '{$p['email']}', '{$p['telefono']}', {$p['id_estado_civil']}, '{$p['password']}')";
    $conexion->query($sql);
}

echo "<h3>Cargando Turnos...</h3>";
// CORREGIDO: Usamos $turno en el foreach, no $turnos
foreach ($turno as $t) {
    $sql = "INSERT INTO turno (fecha, hora, id_medico, id_paciente)
            VALUES ('{$t['fecha']}', '{$t['hora']}', {$t['id_medico']}, {$t['id_paciente']})";
    $conexion->query($sql);
}

echo "<hr><h2>SEED COMPLETADO CORRECTAMENTE ✔✔✔</h2>";
?>