<?php
	
// Realizar conexión
require ('config/conexion.php');

//Validar la sesión
include ('config/validasesion.php');

include ('plantillas/header.php');

?>

	<main>
		<section id="amigos">
			<h2>Mis Amigos</h2>
			<?php
			$datosAmigos = "SELECT * FROM usuarios WHERE USUARIO != '$usuario'
			AND ID IN (SELECT ID_USUARIO2 FROM amistad WHERE ID_USUARIO1 = $_SESSION [id])";
			$datosAmigos = mysqli_query ($conexion, $datosAmigos);
			while ($registro = mysqli_fetch_array ($datosAmigos)) {
			?>
			<div class="amigo">
				<img src=" <?php $registo ['FOTO_PERFIL']?> "height="150">
				<h3><?php echo $registro ['NOMBRE']." ".$registro['APELLIDO'] ?></h3>
				<p><?php echo $registro ['DESCRIPCION'] ?></p>
				<a href="perfilAmigo.php?id=<?php echo $registro['ID']?>" class="boton">Ver Perfil</a>
			</div>
			<?php
			}
			?>
		</section>
	</main>

<?php
	include ('plantillas/footer.php');
?>