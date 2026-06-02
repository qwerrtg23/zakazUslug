<?php

namespace src;

use src\exceptions\InvalidArgumentException;

class User extends Entity{
    protected string $tableName = 'user';

    protected string $id;
    protected string $name = '';
    protected string $login =  '';
    protected string $email =  '';
    protected string $phone =  '';
    protected string $password =  '';
    protected string $token = '';

    protected string $isGuest;
    protected string $isAdmin;
    

    public function validate()
    {
        if(strlen($this->name)<2){
            throw new InvalidArgumentException("Имя должно содержать минимум 2 симола");
        }
        if(!preg_match( '/^[а-яА-Я0-9]+$/' ,$this->login)<2){
            throw new InvalidArgumentException("Логин должен состоять только из букв и цифр");
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            throw new InvalidArgumentException(" email введён не коректно");
        }

        //  var_dump($this->phone);
        // die();
       if (!preg_match('/^\+7\(\d{3}\)-\d{3}(-\d\d){2}$/', $this->phone)){
            throw new InvalidArgumentException('Введите телефон в формате: +7(XXX)-XXX-XX-XX');
        }  
        if(!preg_match( '/^[а-яА-Я0-9]+$/' ,$this->password)<2){
            throw new InvalidArgumentException("Пороль должен состоять только из букв и цифр");
        }  
    
    }

public function save(): bool
    {
        $fields = [
            'name' => $this->name, 
            'login' => $this->login,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => $this->password,

        ];
        return $this->insert($fields);
    }




//    public function save($pdo): bool 
// {
//     try {
//         $this->validate();
//     } catch(InvalidArgumentException $e) {
//         var_dump($e->getMessage());
//         return false;
//     }
//     return true; 
// }


    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM $this->tableName WHERE id = $id";
        $res = $this->db->querySql($sql);
        return $res ? $res[0]: null;
    }

    public function findByColumn(string $columnName, $value, int $limit=0) : ? array
    {
        $limitSql = $limit ? "LIMIT $limit" : "";
        $sql = "SELECT * FROM " . $this->tableName . " WHERE $columnName = '$value' $limitSql";
        $res = $this->db->querySql($sql);

        return $res ? $res : null;
    }
    public function findOneByColumn(string  $columnName, $value): ?self
    {
        $sql = "SELECT * FROM" . $this->tableName . "WHERE $columnName = '$value' LIMIT 1";
        $res = $this->db->querySql($sql);
        return $res ? $res[0] : null;
    }
    public function update($fields): void
    {
        $propValuesArray = [];
        foreach($fields as $key => $value){
            $propValuesArray[] = "$key = '$value";
        }
        $propValues = implode(', ', $propValuesArray);
        $sql = "UPDATE " . $this->tableName. ' '. 'SET' . '' . $propValues.' '." WHERE id = '$this->id'";
        $this->db->querySql($sql);
    }

}









