<?php
session_start();
require_once 'conexion.php';

if (empty($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Listado de Productos</h1>
            <button class="btn-nuevo" id="NuevoProducto">+ Nuevo Producto</button>
        </div>

        <div class="search-bar">
            <div class="search-group">
                <label for="codigo">Código:</label>
                <input style="color:black" type="text" id="codigo" placeholder="Código">
            </div>
            <div class="search-group">
                <label for="nombres">Nombre:</label>
                <input style="color:black" type="text" id="nombres" placeholder="Nombre">
            </div>
            <button class="btn-buscar">
                🔍 Buscar
            </button>
            <button onclick="location.href='index.php'" class="btn-refrescar">
                🔄 refrescar
            </button>
            <div class="cerrar">
                <a href="cerrar_sesion.php" class="btn-cerrar">cerrar sesion</a>
            </div>
        </div>

        <div class="table-container">
            <table id="tablaProductos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio Unitario</th>
                        <th>Stock</th>
                        <th>Proveedor</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="Informacion">
                    <?php 
                    $contador = 1;
                    foreach ($productos as $producto): 
                    // Configurar el color del estado
                    $estado = htmlspecialchars($producto['Estado']);
                    $claseEstado = '';
                    
                    if (strtolower($estado) === 'disponible') {
                        $claseEstado = 'estado-activo';
                    } elseif (strtolower($estado) === 'agotado') {
                        $claseEstado = 'estado-inactivo';
                    }?>
                    <tr>
                        <td><?php echo $contador; ?></td>
                        <td><?php echo htmlspecialchars($producto['Nombre']); ?></td>
                        <td><?php echo htmlspecialchars($producto['Descripcion']); ?></td>
                        <td>$<?php echo number_format($producto['Precio_Unitario'], 2); ?></td>
                        <td><?php echo htmlspecialchars($producto['Stock']); ?></td>
                        <td><?php echo htmlspecialchars($producto['Proveedor']); ?></td>
                        <td><?php echo htmlspecialchars($producto['Categoria']); ?></td>
                        <td class="<?php echo $claseEstado; ?>"><?php echo $estado; ?></td>
                        <td>
                            <div class="actions">
                                <button class="btn-action btn-edit" title="Editar"
                                        data-codigo="<?php echo $producto['Codigo']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($producto['Nombre']); ?>"
                                        data-descripcion="<?php echo htmlspecialchars($producto['Descripcion']); ?>"
                                        data-precio="<?php echo $producto['Precio_Unitario']; ?>"
                                        data-stock="<?php echo $producto['Stock']; ?>"
                                        data-proveedor="<?php echo htmlspecialchars($producto['Proveedor']); ?>"
                                        data-categoria="<?php echo htmlspecialchars($producto['Categoria']); ?>"
                                        data-estado="<?php echo htmlspecialchars($producto['Estado']); ?>">
                                    ✏️
                                </button>
                                <button class="btn-action btn-view" title="Ver">👁️</button>
                                <button class="btn-action btn-delete" title="Eliminar" data-codigo="<?php echo $producto['Codigo']; ?>">🗑️</button>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    $contador++;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


        <!-- Modal para crear/editar producto -->
    <div class="modal fade" id="productoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="productoForm">
                        <input type="hidden" id="producto_id">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio</label>
                            <input type="number" step="0.01" class="form-control" id="precio" required>
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stock" required>
                        </div>
                        <div class="mb-3">
                            <label for="proveedor" class="form-label">Proveedor</label>
                            <input type="text" class="form-control" id="proveedor" required>
                        </div>
                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoria</label>
                            <input type="text" class="form-control" id="categoria" required>
                        </div>
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" required>
                                    <option value="">-- Selecciona --</option>
                                    <option value="Disponible">Disponible</option>
                                    <option value="Agotado">Agotado</option>
                                </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast agregado -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="addedToast" class="toast align-items-center text-white bg-success border-0 shadow rounded" role="alert" aria-live="assertive" aria-atomic="true" style="min-width: 300px;">
            <div class="d-flex">
                <div class="toast-body">
                    ✅ Producto agregado exitosamente
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Toast eliminar -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="deletedToast" class="toast align-items-center text-white bg-danger border-0 shadow rounded" role="alert" aria-live="assertive" aria-atomic="true" style="min-width: 300px;">
            <div class="d-flex">
                <div class="toast-body">
                    🗑️ Producto eliminado correctamente
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
            </div>
        </div>
    </div>

    <!-- Toast editado -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="editedToast" class="toast align-items-center text-white bg-primary border-0 shadow rounded" role="alert" aria-live="assertive" aria-atomic="true" style="min-width: 300px;">
            <div class="d-flex">
                <div class="toast-body">
                    ✏️ Producto editado exitosamente
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            //Mostrar toast se agregó un producto
            if (sessionStorage.getItem('productoAgregado') === 'true') {
                const toast = new bootstrap.Toast($('#addedToast')[0]);
                toast.show();
                sessionStorage.removeItem('productoAgregado');
            }

            //Mostrar toast se eliminó un producto
            if (sessionStorage.getItem('productoEliminado') === 'true') {
                const toast = new bootstrap.Toast($('#deletedToast')[0]);
                toast.show();
                sessionStorage.removeItem('productoEliminado');
            }

            //Mostrar toast se edito un producto
            if (sessionStorage.getItem('productoEditado') === 'true') {
                new bootstrap.Toast($('#editedToast')[0]).show();
                sessionStorage.removeItem('productoEditado');
            }

            // Evento para abrir el modal
            $('#NuevoProducto').on('click', function(e) {
                e.preventDefault();
                $('#productoModal').modal('show');
            });

            // Crear/Editar producto
            $('#productoForm').on('submit', function(e) {
                e.preventDefault();
                const id = $('#producto_id').val();
                const data = {
                    nombre: $('#nombre').val(),
                    descripcion: $('#descripcion').val(),
                    precio: $('#precio').val(),
                    stock: $('#stock').val(),
                    proveedor: $('#proveedor').val(),
                    categoria: $('#categoria').val(),
                    estado: $('#estado').val(),
                };
                
                // Si es edición, agregar el id a los datos
                if (id) {
                    data.id = id;
                }

                $.ajax({
                    url: 'acciones_producto.php' + (id ? '?id=' + id : ''),
                    method: id ? 'PUT' : 'POST',
                    data: data,
                    success: function() {
                        // Cambiar el mensaje según la operación
                        if (id) {
                            sessionStorage.setItem('productoEditado', 'true');
                        } else {
                            sessionStorage.setItem('productoAgregado', 'true');
                        }
                        $('#productoModal').modal('hide');
                        location.reload();
                    }
                });
            });

            // Eliminar producto
            $('.btn-delete').click(function() {
                if (confirm('¿Está seguro de eliminar este producto?')) {
                    const codigo = $(this).data('codigo');
                    $.ajax({
                        url: 'acciones_producto.php?codigo=' + codigo,
                        method: 'DELETE',
                        success: function() {
                            sessionStorage.setItem('productoEliminado', 'true');
                            $('#productoModal').modal('hide');
                            location.reload();
                        }
                    });
                }
            });

            // Cargar datos para editar
            $('.btn-edit').click(function() {
                const producto = $(this).data();
                $('#producto_id').val(producto.codigo);
                $('#nombre').val(producto.nombre);
                $('#descripcion').val(producto.descripcion);
                $('#precio').val(producto.precio);
                $('#stock').val(producto.stock);
                $('#proveedor').val(producto.proveedor);
                $('#categoria').val(producto.categoria);
                $('#estado').val(producto.estado);
                $('#productoModal').modal('show');
            });

            // Filtrado por nombre y código
            $('.btn-buscar').on('click', function() {
                const codigo = $('#codigo').val().toLowerCase();
                const nombre = $('#nombres').val().toLowerCase();

                $('#tablaProductos tbody tr').each(function() {
                    const textoCodigo = $(this).find('td').eq(0).text().toLowerCase();
                    const textoNombre = $(this).find('td').eq(1).text().toLowerCase();

                    const coincideCodigo = !codigo || textoCodigo.includes(codigo);
                    const coincideNombre = !nombre || textoNombre.includes(nombre);

                    if (coincideCodigo && coincideNombre) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });


        });
    </script>
</body>
</html>