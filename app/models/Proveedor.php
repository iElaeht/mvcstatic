<?php

//1. Acceder a la clase conexion
require_once 'Conexion.php';

//2. El proveedor heredará las funcionalidad de la clase Conexion
class Proveedor extends Conexion
{

  //3. Creamos un atributo donde guardamos la conexión

  private $pdo;
  //4.En el constructor, guardamos la conexion activa
  public function __construct()
  {
    $this->pdo = parent::getConexion();
  }
  public function listar()
  {
    try {
      $sql = "
        SELECT 
        id,razonSocial,ruc,telefono,origen,contacto,confianza,created,updated
        FROM proveedor
      ";
      $consulta = $this->pdo->prepare(query: $sql);

      $consulta->execute();
      return $consulta->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
      return [];
    }
  }
  public function registrar($registro = []): int
  {
    try {
      $sql = "
      INSERT INTO
    productos (
        razonSocial,ruc,telefono,origen,contact) VALUES
        (?,?,?,?,?)
      ";

      $consulta = $this->pdo->prepare($sql);
      $consulta->execute(
        array(
          $registro['razonSocial'],
          $registro['ruc'],
          $registro['telefono'],
          $registro['origen'],
          $registro['contact']
        )
      );

      return $this->pdo->lastInsertId();

    } catch (Exception $e) {
      return -1;
    }
  }
  public function actualizar($registro = []): int
  {
    try {
      $sql = "
        UPDATE proveedor SET 
        razonSocial = ?,
        ruc = ?,
        telefono = ?,
        origen = ?,
        contacto = ?,
        confianza = ?
      WHERE id = ? 
      ";

      $consulta = $this->pdo->prepare($sql);

      $consulta->execute(
        array(
          $registro['razonSocial'],
          $registro['ruc'],
          $registro['telefono'],
          $registro['origen'],
          $registro['contacto'],
          $registro['confianza'],
          $registro['id']
        )
      );

      return $consulta->rowCount();
    } catch (Exception $e) {
      return -1;
    }
  }
  public function eliminar($id): int
  {
    try {
      $sql = "DELETE FROM proveedor WHERE id= ?";
      $consulta = $this->pdo->prepare(query: $sql);

      $consulta->execute(
        params: array($id)
      );

      return $consulta->rowCount();

    } catch (Exception $e) {
      return -1;
    }
  }

}