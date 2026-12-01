<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container py-4">
        <h2>Detalle del producto</h2>

        <dl class="row mt-4">
            <dt class="col-sm-3">Código</dt>
            <dd class="col-sm-9">{{ $producto->codigo }}</dd>

            <dt class="col-sm-3">Descripción</dt>
            <dd class="col-sm-9">{{ $producto->descripcion }}</dd>

            <dt class="col-sm-3">Unidad de medida</dt>
            <dd class="col-sm-9">{{ $producto->unidad_medida }}</dd>

            <dt class="col-sm-3">Precio</dt>
            <dd class="col-sm-9">{{ $producto->precio }}</dd>

            <dt class="col-sm-3">Categoría</dt>
            <dd class="col-sm-9">{{ $producto->categoria->nom_categoria ?? '-' }}</dd>
        </dl>

        <a href="{{ route('producto.index') }}" class="btn btn-secondary">Volver</a>
        <a href="{{ route('producto.edit', $producto) }}" class="btn btn-warning">Editar</a>
    </div>
</body>
</html>
