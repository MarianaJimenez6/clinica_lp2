<?php
include("../config/conexion.php");

// ==============================
// 1. Datos base

$passAdmin = password_hash("admin123", PASSWORD_DEFAULT);

$admin = [
 1,
 "admin",
 "admin1234"
];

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
    ["Montevideo", 2],
    ["Santiago", 3]
];

$medico = [
    [
        "nombre" => "Dr. Juan Pérez",
        "email" => "juan@example.com",
        "telefono" => "2644728392",
        "id_pais" => 1,
        "id_provincia" => 1,
        "id_estado_civil" => 1,
        "id_especialidad" => 1,
        "rol" => "medico",
        "password" => password_hash("juan1234", PASSWORD_BCRYPT)
    ],
    [
        "nombre" => "Dra. Ana Gómez",
        "email" => "ana@example.com",
        "telefono" => "264728392",
        "id_pais" => 1,
        "id_provincia" => 2,
        "id_estado_civil" => 2,
        "id_especialidad" => 2,
        "password" => password_hash("ana1234", PASSWORD_BCRYPT)
    ]
];

$paciente = [
    [
        "nombre" => "María López",
        "email" => "maria@example.com",
        "telefono" => "123456789",
        "id_estado_civil" => 1
    ],
    [
        "nombre" => "Carlos Pérez",
        "email" => "carlos@example.com",
        "telefono" => "987654321",
        "id_estado_civil" => 2
    ],
    [
        "nombre" => "Lucía Fernández",
        "email" => "lucia@example.com",
        "telefono" => "351789654",
        "id_estado_civil" => 3
    ]
];

// ---------------------------------------------
// Datos Turnos (IMPORTANTE: debe haber médicos creados)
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


$sql = "INSERT INTO admin (nombre, usuario, password) 
        VALUES ('Administrador', 'admin', '$passAdmin')";
// ==============================
// 2. Insertar Especialidades
echo "<h3>Cargando especialidades...</h3>";

foreach ($especialidad as $e) {
    $sql = "INSERT INTO Especialidad (nombre) VALUES ('$e')";
    $conexion->query($sql);
    echo "✔ Especialidad cargada: $e <br>";
}

// ==============================
// 3. Insertar Estados Civiles
echo "<h3>Cargando estados civiles...</h3>";

foreach ($estado_civil as $ec) {
    $sql = "INSERT INTO Estado_civil (nombre) VALUES ('$ec')";
    $conexion->query($sql);
    echo "✔ Estado civil cargado: $ec <br>";
}

// ==============================
// 4. Insertar Países
echo "<h3>Cargando países...</h3>";

foreach ($pais as $p) {
    $sql = "INSERT INTO Pais (nombre) VALUES ('$p')";
    $conexion->query($sql);
    echo "✔ País cargado: $p <br>";
}

// ==============================
// 5. Insertar Provincias
echo "<h3>Cargando provincias...</h3>";

foreach ($provincia as $prov) {
    $sql = "INSERT INTO Provincia (nombre, id_pais) VALUES ('$prov[0]', $prov[1])";
    $conexion->query($sql);
    echo "✔ Provincia cargada: $prov[0] <br>";
}

// ==============================
// 6. Insertar Médicos (usuarios)
echo "<h3>Cargando médicos...</h3>";

foreach ($medico as $m) {
    $sql = "INSERT INTO Medico 
            (nombre, email, telefono, id_pais, id_provincia, id_estado_civil, id_especialidad, password)
            VALUES (
                '{$m['nombre']}',
                '{$m['email']}',
                '{$m['telefono']}',
                {$m['id_pais']},
                {$m['id_provincia']},
                {$m['id_estado_civil']},
                {$m['id_especialidad']},
                '{$m['password']}'
            )";

    $conexion->query($sql);
    echo "✔ Médico cargado: {$m['email']} <br>";
}

// ---------------------------------------------
// 7. Insertar pacientes
echo "<h3>Insertando Pacientes...</h3>";

foreach ($pacientes as $p) {
    $sql = "INSERT INTO paciente (nombre, email, telefono, id_estado_civil)
            VALUES (
                '{$p['nombre']}', 
                '{$p['email']}', 
                '{$p['telefono']}', 
                 {$p['id_estado_civil']}
            )";

    if (mysqli_query($conexion, $sql)) {
        echo "✔ Paciente '{$p['nombre']}' insertado.<br>";
    } else {
        echo "❌ Error insertando '{$p['nombre']}': " . mysqli_error($conexion) . "<br>";
    }
}

// ---------------------------------------------
// 8. Insertar turnos
echo "<br><h3>Insertando Turnos...</h3>";

foreach ($turnos as $t) {
    $sql = "INSERT INTO turno (fecha, hora, id_medico, id_paciente)
            VALUES (
                '{$t['fecha']}',
                '{$t['hora']}',
                 {$t['id_medico']},
                 {$t['id_paciente']}
            )";

    if (mysqli_query($conexion, $sql)) {
        echo "✔ Turno del {$t['fecha']} a las {$t['hora']} insertado.<br>";
    } else {
        echo "❌ Error insertando turno: " . mysqli_error($conexion) . "<br>";
    }
}

echo "<hr><h2>SEED COMPLETADO ✔✔✔</h2>";
?>
