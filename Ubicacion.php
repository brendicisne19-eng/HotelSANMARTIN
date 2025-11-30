<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ubicación - HotelSys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="style.css">

</head>
<body class="bg-light text-dark">

<div class="container d-flex justify-content-center mt-5">

    <div class="w-100" style="max-width: 750px;">

        <div class="text-center mb-4">
            <h1 class="fw-bold text-dark">Ubicación</h1>
            <p class="fs-5 text-dark">
                Encuéntranos fácilmente en esta zona céntrica y accesible.
            </p>
        </div>

        <div class="card shadow-sm p-4 border-0 text-center">
            <h4 class="fw-semibold mb-2 text-dark">Dirección</h4>
            <p class="fs-5 mb-2 text-dark">
                Plan de San Luis No. 25<br>
                C.P. 55850<br>
                San Martín de las Pirámides, Estado de México, México
            </p>

            <!-- BOTÓN CÓMO LLEGAR -->
            <a class="btn btn-primary mt-3"
               href="https://www.google.com/maps/dir/?api=1&destination=Plan+de+San+Luis+25,+55850+San+Martín+de+las+Pirámides,+Estado+de+México"
               target="_blank">
                📍 Cómo llegar
            </a>
        </div>

        <!-- SECCIÓN: Cómo llegar -->
        <div class="card shadow-sm p-4 border-0 mt-4">
            <h4 class="fw-semibold mb-3 text-center text-dark">Cómo llegar</h4>

            <ul class="list-group text-dark">
                <li class="list-group-item">
                    <strong>🚗 En carro:</strong> Aproximadamente <strong>6–8 minutos</strong> desde el centro de San Martín.
                </li>
                <li class="list-group-item">
                    <strong>🚶 Caminando:</strong> Cerca de <strong>20–25 minutos</strong> a pie.
                </li>
                <li class="list-group-item">
                    <strong>🚌 En camión:</strong> Entre <strong>10–15 minutos</strong> dependiendo la ruta local.
                </li>
                <li class="list-group-item">
                    <strong>🏍️ En moto:</strong> Aproximadamente <strong>4–6 minutos</strong>.
                </li>
            </ul>
        </div>

        <h3 class="mt-5 mb-3 fw-semibold text-center text-dark">Mapa</h3>

        <!-- MAPA ACTUALIZADO -->
        <div class="rounded overflow-hidden shadow-sm">
            <iframe
                src="https://www.google.com/maps?q=Plan+de+San+Luis+25,+55850+San+Martín+de+las+Piramides,+Estado+de+México&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>

</div>

</body>
</html>
