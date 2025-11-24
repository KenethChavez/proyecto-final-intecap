<?php
session_start();
include("php/conexion.php");

if(isset($_POST['login'])){
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $password = $_POST['password'];

    $result = $conexion->query("SELECT * FROM admin WHERE usuario='$usuario'");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['admin'] = $usuario;
            header("Location: admin.php"); // redirige al panel admin
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<link rel="stylesheet" href="css/login.css">
<h1>Login Admin</h1>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
<form method="POST">
    Usuario: <input type="text" name="usuario" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Entrar</button>
</form>
