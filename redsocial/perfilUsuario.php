<?php
// Obtener ID
$id = $_GET ['id'];

// Realizar conexión
require ('config/conexion.php');

// Validar sesión
include ('config/validarSesion.php');

// Realizar consulta
$datos = mysqli_query($conexion, "SELECT * FROM usuarios WHERE ID = ${id}");
$datos = mysqli_fetch_assoc($datos);

	include ('plantillas/header.php');
?>

	<main>
		<section id="perfil">
			<img src="<?php echo "$datos [FOTO_PERFIL]"; ?>">
			<h1> <?php echo "$datos [USUARIO]"; ?> </h1>
			<p> <?php echo "$datos[NOMBRE]"." "."$datos[APELLIDO]"; ?> </p>
			<a href= "config/agregarAmigo.php?id=<?php echo $datos['ID']?>" class="boton"> Agregar</a>
			</section>


			<section id = "fotos">
				<h2> Fotos </h2>
				<?php
				$misFotos = "SELECT * FROM fotos WHERE ID_USUARIO = ${id} LIMIT 2";
				$misFotos = mysqli_query ($conexion, $misFotos);
				while ($registro = mysqli_fetch_array ($misFotos)){
			?>
			<div class = "foto">
				<img src="<?php echo "img/" .$datos['USUARIO']. "/".$registro['NOMBRE_FOTO']; ?> ">
				
			</div>
			<?php
			}
			?>
		</section>
	</main>

<?php
	include ('plantillas/footer.php');
?>