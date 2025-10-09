<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container text-center">
        <div class="row">
            <div class="col">
             </div>
            <div class="col">
             <h1> </h1>
            </div>
            <div class="col">
             </div>


        <div class="row">
          
            <div class="col">
            <div class="col">
             <div class="container mt-5">
              
                <form id="formEditProject" method="GET">
                    <div class="mb-3">
                        <label for="id" class="form-label">Ingrese el ID del Proyecto</label>
                        <input type="number" class="form-control" id="id" name="id" placeholder=" " required>
                    </div>
                    <button type="submit" class="btn btn-primary">Buscar para Actualizar</button>
                </form>

              <script>
                document.getElementById('formEditProject').addEventListener('submit', function (e) {
                    e.preventDefault(); // evita el envío automático
                    const id = document.getElementById('id').value;
                    if (id) {
                        // redirige dinámicamente a la ruta con el ID
                        window.location.href = `/projects/${id}/edit`;
                    }
                });
              </script>

            </div>
            </div>


            </div>
            
            <div class="col">
              <form action = "{{route('projects.store')}}" method="post">
                @csrf
                @method('POST')
                <label for="id" class="form-label">Ingrese el nombre del proyecto</label>
                <input class="form-control" name="nombre" id="nombre" type="text" placeholder="" aria-label="Titulo del proyecto">
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Descripcion del Proyecto</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
             </form>
             </div>

             
            <div class="col">
             <div class="container mt-5">
                <form id="formDeleteProject" method="GET">
                    <div class="mb-3">
                        <label for="id_delete" class="form-label">Ingrese el ID del Proyecto</label>
                        <input type="number" class="form-control" id="id_delete" name="id" placeholder=" " required>
                    </div>
                    <button type="submit" class="btn btn-danger">Buscar para Eliminar</button>
                </form>

                <script>
                    document.getElementById('formDeleteProject').addEventListener('submit', function (e) {
                        e.preventDefault();
                        const id = document.getElementById('id_delete').value;
                        if (id) {
                            window.location.href = `/projects/${id}/delete`;
                        }
                    });
                </script>

              
            </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>