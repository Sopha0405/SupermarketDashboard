<?php
class producto{
    public $conex;
    public $id;
    public $id_categoria;
    public $codigo;
    public $descripcion;
    public $imagen;
    public $stock;
    public $precio_compra;
    public $precio_venta;
    public $ventas; 
    public $fecha;
    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function Listar(){
        try {
            $stmt = $this->conex->prepare("SELECT p.*,c.categoria FROM productos as p
            INNER JOIN categorias as c ON p.id_categoria=c.id WHERE p.estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function ListasDesplegable(string $tableName){
        try {
            $stmt = $this->conex->prepare("SELECT * FROM {$tableName} WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function Insertar(producto $prod){
        try {
           $sql = "INSERT INTO productos(id_categoria,codigo,descripcion,imagen,stock,
           precio_compra,precio_venta,ventas,fecha,estado) VALUES(?,?,?,?,?,?,?,?,?,1)";
           $this->conex->prepare($sql)->execute(array(
                $prod->id_categoria, 
                $prod->codigo,
                $prod->descripcion,
                $prod->imagen,
                $prod->stock,
                $prod->precio_compra,
                $prod->precio_venta, 
                $prod->ventas,
                $prod->fecha
           ));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function Editar(producto $prod){
        try {
           $sql = "UPDATE productos SET id_categoria=?, codigo=?, descripcion=?, imagen=?, stock=?, precio_compra=?, precio_venta=?, ventas=?, fecha=? WHERE id=?";
           $this->conex->prepare($sql)->execute(array(
                $prod->id_categoria, 
                $prod->codigo,
                $prod->descripcion,
                $prod->imagen,
                $prod->stock,
                $prod->precio_compra,
                $prod->precio_venta,
                $prod->ventas,
                $prod->fecha,
                $prod->id  
            ));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function Eliminar($id){
        try {
            $sql="UPDATE productos SET estado=0 WHERE id=?";
            $this->conex->prepare($sql)->execute(array($id));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
?>