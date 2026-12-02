<?php
session_start();
if (isset($_SESSION['datos'])) {
    unset($_SESSION['datos']);
    echo "Datos eliminados";
} else {
    echo "No hay datos guardados";
}
