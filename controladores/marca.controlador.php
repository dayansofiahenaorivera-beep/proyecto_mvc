<?php

require_once "modelos/Marca.php";

class MarcaControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Marca();
    }

    public function MostrarTodo()
    {
        $marcas = $this->modelo->TraerMarcas();

        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/listado.php";
        require "vistas/plantilla/pie.php";
    }

    public function Formulario()
    {
        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
            $marca = $this->modelo->TraerPorId($_GET['id']);
        } else {
            $marca = null;
        }

        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/formulario.php";
        require "vistas/plantilla/pie.php";
    }

    public function Guardar()
    {
        if (isset($_POST['id']) && intval($_POST['id']) > 0) {
            $this->modelo->Actualizar($_POST);
        } else {
            $this->modelo->Insertar($_POST);
        }

        header("location:?c=marca&a=mostrartodo");
        exit;
    }

    public function Borrar()
    {
        if (isset($_GET['id'])) {
            $this->modelo->Eliminar($_GET['id']);
        }

        header("location:?c=marca&a=mostrartodo");
        exit;
    }
}
