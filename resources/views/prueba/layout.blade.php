<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>titulo - @yield('titulo')</title>
</head>
<body>
	<div class="todo" style="background-color: rgba(0, 0, 0, 0.5); width: 75%; margin: auto; border-radius: 15px; padding: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.6); background: rgba(255, 255, 255, 0.2);">
	<div class="arriba">
		<header>
        <p class="titulo"> mi pagina web</p> 
    </header>

    <nav>
				<a href="">principal</a>
				<a href="">acerda de charles</a>
    </nav>
	</div>
    <main>
        <section>
            <!-- Sección de contenido -->
        </section>

        <article>
					<div class="contenido">
            @yield('content')
					</div>
					<div class="dragon">
						<model-viewer src="{{ asset('models/swordfish_ll/scene.gltf') }}" camera-controls
  					auto-rotate
  					style="width: 100%; height: 600px;"></model-viewer>
					</div>
				</article>

        <aside>
        </aside>
    </main>

    <footer>
        <p>contactanos
					<br>Descubre guías detalladas, inspiración y consejos prácticos <br> para planificar tu próximo viaje. <br> Desde destinos exóticos hasta escapadas locales. <br> ¡Viaja más y gasta menos!</p>
    </footer>
		</div>

		<style>
			.titulo{
				font-family: 'Orbitron', sans-serif;
				text-align: left;
				position: relative;
				left: 10%;
				letter-spacing: 4px;
				transition: all 0.3s ease;
				font-size: 20px
			}
			.dragon{
				
				width: 50%;
				transition: transform 0.4s ease;
			}
			.contenido{
				width: 50%;
				height: 300px;
				position: relative;
				top: 150px;
				transition: text-shadow 0.4s ease;
			}
			.contenido:hover{
				text-shadow: 4px 4px 15px rgba(0,0,0,0.6);

			}
			article{
				display: flex;
			}
			body{
				text-align: center;
				background-image: url("/img/paisaje1.jpg");
				background-size: cover;
				background-repeat: no-repeat;
				background-position: center;
				min-height: 100vh;			
			}
			header{
				padding: 20px;
				width: 35%;
			}
			nav{
				padding: 10px;
				width: 35%;
			}
			main{
				margin-left: 14%;
				margin-right: 14%;
				
			}
			footer{
				padding: 10px;
				margin-left: 13.5%;
				margin-right: 13.5%;
				justify-content: center;


			}

			.arriba{
				display: flex;
				justify-content: center;
			}
			p{
				font-family: 'Orbitron', sans-serif;
  			color: #ff0055;
  			letter-spacing: 4px;
  			transition: all 0.3s ease;
			}
			p:hover{
				color: #00fff7;
				text-shadow:
					0 0 10px #00fff7,
					0 0 30px #00fff7;
				transform: skew(-5deg);
			}
			h3{
				font-family: 'Orbitron', sans-serif;
  			color: #ff0055;
  			letter-spacing: 4px;
  			transition: all 0.3s ease;
			}
			h3:hover{
				color: #00fff7;
				text-shadow:
					0 0 10px #00fff7,
					0 0 30px #00fff7;
				transform: skew(-5deg);
			}
		</style>


		<!-- Import the component -->
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
</body>
</html>