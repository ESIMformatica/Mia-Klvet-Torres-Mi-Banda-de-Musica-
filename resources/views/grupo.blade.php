<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Coldplay - Fix You</title>
<style>
body{font-family:Arial;margin:40px;background:#f4f4f4}
.card{background:white;padding:20px;border-radius:10px}
</style>
</head>
<body>
<div class="card">
<h1>{{ $grupo }}</h1>
<h2>{{ $tema }}</h2>

<h3>Integrantes</h3>
<ul>
@foreach($integrantes as $integrante)
<li>{{ $integrante }}</li>
@endforeach
</ul>

<h3>Canción: {{ $cancion }}</h3>

<p>
Fix You es una de las canciones más populares de Coldplay y transmite un mensaje de apoyo,
esperanza y superación.
</p>

<a href="/curiosidad">Ver curiosidad sobre Coldplay</a>
</div>
</body>
</html>
