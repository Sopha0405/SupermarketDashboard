<?php
require_once 'model/producto.php';

class productoController
{
    private $model;

    public function __construct()
    {
        $this->model = new producto();
    }

    public function Index()
    {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }

    public function IndexPage()
    {
        require_once 'view/header.php';
        require_once 'view/frproducto.php';
        require_once 'view/footer.php';
    }

    public function InsEditar()
    {
        $pro = new producto();
        $pro->id_categoria = $_REQUEST['id_categoria'];
        $pro->codigo = $_REQUEST['codigo'];
        $pro->descripcion = $_REQUEST['descripcion'];
        $pro->stock = $_REQUEST['stock'];
        $pro->precio_compra = $_REQUEST['precio_compra'];
        $pro->precio_venta = $_REQUEST['precio_venta'];
        $pro->ventas = $_REQUEST['ventas'];
        $pro->fecha = $_REQUEST['fecha'];

        // Manejo de la imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $ruta = "view/img/productos/" . basename($_FILES['imagen']['name']);
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
                $pro->imagen = $ruta;
            } else {
                die("Error: No se pudo mover la imagen.");
            }
        } else {
            $pro->imagen = "view/img/productos/default/anonymous.png";  
        }   


        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] === 'nuevo') {
                $this->model->Insertar($pro);
            } elseif (isset($_REQUEST['ac']) && $_REQUEST['ac'] === 'editar') {
                $pro->id = $_REQUEST['id'];
                $this->model->Editar($pro);
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }

        // Redirigir después de completar
        header('Location: index.php?c=producto');
        exit;
    }

    public function Eliminar()
    {
        try {
            $this->model->Eliminar($_REQUEST['id']);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }

        header('Location: index.php?c=producto');
        exit;
    }
}
