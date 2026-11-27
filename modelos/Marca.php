<?php

class Marca
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerMarcas()
    {
        try {
            $sql = "SELECT * FROM marca";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerPorId($id)
    {
        try {
            $sql = "SELECT * FROM marca WHERE id = ?";
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Insertar($datosMarca)
    {
        try {
            $sql = "INSERT INTO marca (nombre, descripcion) VALUES (?, ?)";

            return $this->pdo->prepare($sql)->execute(array(
                $datosMarca['nombre'],
                $datosMarca['descripcion']
            ));

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Actualizar($datosMarca)
    {
        try {
            $sql = "UPDATE marca SET nombre = ?, descripcion = ? WHERE id = ?";

            return $this->pdo->prepare($sql)->execute(array(
                $datosMarca['nombre'],
                $datosMarca['descripcion'],
                $datosMarca['id']
            ));

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Eliminar($id)
    {
        try {
            $sql = "DELETE FROM marca WHERE id = ?";
            $this->pdo->prepare($sql)->execute(array($id));

        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}
