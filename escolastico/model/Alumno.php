<?php

require_once __DIR__ . '/../config/database.php';

class Alumno{

    private $db;

    public function __construct()
{
        $this->db = Database::connect(); 
        
    //cargo las caracteristicas de la base de datos
}

public function crear($data){

    try {
        $sql = "INSERT INTO alumnos
        (id_alumno, nombres, apellidos, correo, telefono, estado)
        VALUES
        (:id, :nom, :ape, :correo, :tel, :estado)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ":id" => $data["id_alumno"],
            ":nom" => $data["nombres"],
            ":ape" => $data["apellidos"],
            ":correo" => $data["correo"],
            ":tel" => $data["telefono"],
            ":estado" => $data["estado"]
        ]);
        

    } catch (PDOException $e) {
        die("ERROR INSERT: " . $e->getMessage());
    }
}

public function obtenerTodos(){
    $sql = "SELECT * FROM alumnos ORDER BY id_alumno DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function obtenerPorID($id){

    $sql= "SELECT * FROM alumnos WHERE id_alumno = ?";
            $stmt = $this->db->prepare($sql);
             $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);     

    }

    public function actualizar($data){
    try {
        $sql = "UPDATE alumnos SET
        nombres = ?,
        apellidos = ?,
        correo = ?,
        telefono = ?,
        estado = ?
        WHERE id_alumno = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['nombres'],
            $data['apellidos'],
            $data['correo'],
            $data['telefono'],
            $data['estado'],
            $data['id_alumno']
        ]);

    } catch (PDOException $e) {
        die("ERROR UPDATE: " . $e->getMessage());
    }
}

    public function eliminar ($id){

    $sql= "DELETE FROM alumnos WHERE id_alumno = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);

    }

}

?>