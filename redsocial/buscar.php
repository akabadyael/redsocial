<?php
//Realizar conexion
require ('config/conexion.php');

//Validar la sesión
include ('config/validarSesion.php');
include ('plantillas/header.php');

?>

	<main>
		<section id="amigos">
			<h2>Buscar amigos</h2>
			<?php
			$datosUsuarios = "SELECT * FROM usuarios WHERE USUARIO != '$usuario' 
			AND ID NOT IN (SELECT ID_USUARIO2 FROM amistad WHERE ID_USUARIO1 = 
		        $_SESSION [id])";
			
			$datosUsuarios = mysqli_query($conexion, $datosUsuarios);
			while ($registro = mysqli_fetch_array($datosUsuarios)) {
			?>
			<div class= "amigo">
				<img src=" <?php echo $registro['FOTO_PERFIL'] ?>" height= "150">
				<h3> <?php echo $registro ['NOMBRE']." ".$registro['APELLIDO'] ?></h3>
				<p><?php echo $registro ['DESCRIPCION'] ?></p>
				<a href= "perfilUsuario.php?id=<?php echo $registro['ID']?>" class= "boton"> Ver Perfil</a>
				<a href= "config/agregarAmigo.php?id=<?php echo $registro['ID']?>" class="boton"> Agregar</a>
			</div>
			<?php
			}
			?>
			</section>
		</main>
		<?php
		include ('plantillas/footer.php');
		?>