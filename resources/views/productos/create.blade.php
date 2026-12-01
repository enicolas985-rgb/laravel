<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h2>Registro de Productos</h2>
        </header>

        <section class="mt-4">

            {{-- Mensaje de registro exitoso --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Mensajes de errores de validación --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('producto.store') }}"
                  method="post" novalidate>

                @csrf

                <div class="row">

                    <div class="form-group col-12 col-md-6">
                        <label for="descripcion">Descripción</label>
                        <input type="text"
                               class="form-control"
                               id="descripcion"
                               name="descripcion"
                               value="{{ old('descripcion') }}"
                               placeholder="Ingrese la descripción">
                    </div>

                    <div class="form-group col-12 col-md-6">
                        <label for="unidad_medida">Unidad de medida</label>
                        <input type="text"
                               class="form-control"
                               id="unidad_medida"
                               name="unidad_medida"
                               value="{{ old('unidad_medida') }}"
                               placeholder="Ingrese la unidad de medida">
                    </div>

                    <div class="form-group col-12 col-md-6">
                        <label for="precio">Precio</label>
                        <input type="text"
                               class="form-control"
                               id="precio"
                               name="precio"
                               value="{{ old('precio') }}"
                               placeholder="Ingrese el precio">
                    </div>

                    <div class="form-group col-12 col-md-6">
                        <label for="categoria_codigo">Categoría</label>
                        <input type="text"
                               class="form-control"
                               id="categoria_codigo"
                               name="categoria_codigo"
                               value="{{ old('categoria_codigo') }}"
                               placeholder="Ingrese la categoría">
                    </div>

                    <div class="center mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar
                        </button>
                    </div>

                </div>
            </form>
        </section>
    </div>
</body>
</html>