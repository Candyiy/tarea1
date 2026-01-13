
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <h1>Lista de Cursos</h1>

<ul class="lista-cursos">
  @foreach($lista as $item)
    <li class="curso">
      <div class="info">
        <span class="nombre">Nombre: {{$item['nombre']}}</span>
        <span class="piso">Piso: {{$item['piso']}}</span>
      </div>
    </li>
  @endforeach
</ul>

<style>
 /* Reset y fondo general */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    text-align: center;
				background-image: url("/img/paisaje1.jpg");
				background-size: cover;
				background-repeat: no-repeat;
				background-position: center;
				min-height: 100vh;		
    padding: 40px;
}

/* Título */
h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
    font-size: 2.2rem;
}

/* Lista sin estilos por defecto */
.lista-cursos {
    list-style: none;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Tarjetas de curso */
.curso {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.curso:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Contenido del curso */
.curso .info {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.curso .nombre {
    font-size: 1.2rem;
    font-weight: 600;
    color: #34495e;
}

.curso .piso {
    font-size: 1rem;
    font-weight: 500;
    color: #16a085;
}

/* Efecto hover elegante en texto */
.curso:hover .nombre {
    color: #2980b9;
}


</style>
</body>
</html>

