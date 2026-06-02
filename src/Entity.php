<?php

namespace src;

use src\services\Request;
use src\services\Db;


abstract class Entity
{
  protected string $tableName;
  protected string $id;

public function __construct( protected Db $db)
{
  $this -> db= $db;
}

public function load(array $fields): void{
  foreach ($fields as $key => $value){
    if (property_exists($this, $key)){
          $this->$key = $value;
    }
  }
}

public function insert(array $fields): array|bool
{
  $props = [];
  $values = [];
  foreach($fields as $key => $value){
    $props[] = $key ;
    $values[] = $value;

  }
  $propsViaSemicolon = implode(',', $props);
  $valuesViaSemicolon = implode('","', $values);
  $sql = ' INSERT INTO '. $this->tableName . '('. $propsViaSemicolon . ')'. 'VALUES ("'. $valuesViaSemicolon . '")';
  return $this->db->querySql($sql);
}

public function update(array $fields): void
{
  $propValuesArray = [];
  foreach($fields as $key => $value){
    $propValuesArray[] = "$key='$value'";
  }
  $propValues = implode(', ', $propValuesArray);
  $sql = "UPDATE " . $this->tableName.' '. 'SET'.''. $propValues. ' '." WHERE id = '$this->id'";
  $this->db->querySql($sql);
}

public function delete(): bool
{
  $sql = 'DELETE FROM '. $this->tableName . " WHERE id = '$this->id'";
  return $this->db->query($sql);
}

public function findAll(): ?array
{
  $sql = 'SELECT * FROM ' . $this->tableName;
  $result = $this->db->querySql($sql);
  if ($result === false) return null;
  return $result;
}




}















