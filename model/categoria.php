<?php
class categoria 
{
    private $conex;
    public $id;
    public $nombre;
    public $estado;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e)
        {
            die($e->getMessage());
        }       
    }
    public function Listar(){
      try {
            $stmt = $this->conex->prepare("SELECT * FROM categoria WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}