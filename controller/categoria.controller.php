<?php 
require_once 'model/categoria.php';
class CategoriaController
{
    private $model;
    public function __construct()
    {
        $this->model=new categoria();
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
        require_once 'view/frcategoria.php';
        require_once 'view/footer.php';
    }
    public function InsEditar()
    { 
        $cat = new categoria();
        $cat->nombre = $_REQUEST['nombre'];
        $cat->estado = $_REQUEST['estado']; 
        
         // Verificar si 'ac' está presente y su valor
        if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
            $this->model->Insertar(cat: $cat);                       
        } else if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
            $cat->id = $_REQUEST['id']; 
            $this->model->Editar($cat);                        
        }    
    // Redirigir después de la operación
    header('Location: index.php?c=categoria'); 
    }
    public function Eliminar()
    {
        $this->model->Eliminar(id: $_REQUEST['id']);
        header('Location: index.php?c=categoria');
    }
}