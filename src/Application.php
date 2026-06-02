<?php
namespace src;

use src\Entity;
use src\services\Db;
use src\exceptions\InvalidArgumentException;


class Application extends Entity{

//    private string $tableName = 'application';
    private string $ib;
    private string $date; 
    private string $user_id;
    private string $content;
    private string $time; 
    private string $status_id;

    public function __construct($ib, $user_id, $date, $time, $status_id, $content){
        $this->ib = $ib;
        $this->date = $date;
        $this->user_id = $user_id;
        $this->content = $content;
        $this->time = $time;
        $this->$status_id = $status_id;

    }

    public function validate()
    {
        // var_dump($this->date);
        // die;
        if (empty($this->date)) {
            throw new InvalidArgumentException('Дата обязательна для заполнения.');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->date)) {
            throw new InvalidArgumentException('Неверный формат даты. Ожидается ГГГГ-ММ-ДД.');
        }

        if (empty($this->content)) {
            throw new InvalidArgumentException('Контент не может быть пустым.');
        }
        // if (trim($this->content) === '') {
        //     throw new InvalidArgumentException('Контент не должен состоять из одних пробелов.');
        // }
        if (mb_strlen($this->content) > 1000) {
            throw new InvalidArgumentException('Контент слишком длинный (максимум 1000 символов).');
        }

        if (empty($this->time)) {
            throw new InvalidArgumentException('Время обязательно для заполнения.');
        }
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $this->time)) {
            throw new InvalidArgumentException('Неверный формат времени. Ожидается ЧЧ:ММ (от 00:00 до 23:59).');
        }

    }

    public function save(){
        $fields = [
            'id' => $this->id, 
            'date' => $this->date,
            'user_id' => $this->user_id,
            'content' => $this->content,
            'time' => $this->time, 
            'status_id' => $this->status_id, 
        ];
                try {
            $this->validate();
            return $this->insert($fields);
        } catch (InvalidArgumentException $e) {
            throw new InvalidArgumentException($e->getMessage());
        }
    }

    public function getAllApplication(): array
    {
        try {
            $application = $this->findAll();
            if (!$application) {
                return [];
            }
            return $application;
        } catch (\Exception $e) {
            throw new InvalidArgumentException('Ошибка при получении заявок.');
        }
        
    }




        
}

//     if (session_status() == 'PHP_SESSION_NONE') {
//     session_start();
// }
//     if (empty($_SESSION['user_id'])) {
//     header('Location: index.php');
//     exit();
// }

// $currentUserId = $_SESSION['user_id'];


// class Data{
//     public function findByColumn (string $columnName, $value, int $limit=0) : ? array
//     {
//         $sql = ' SELECT *  FROM ' . $this->t;
//         $request = $this->db->querySql($sql);
//         if ($request === false) return null;

//         return $result;
//     }

// }










