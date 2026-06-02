<?php

namespace src;

use src\Entity;
use src\exceptions\InvalidArgumentException;

class Feedback extends Entity
{
    protected string $id;
    protected string $phone;
    protected string $fio;
//    protected string $text;
    protected string $name;
    protected string $tableName = 'feedback';
    protected string $feedback;

    protected array $image_file;


    public function getFio(): string
    {
        return $this->fio;
    }
    
    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getText(): string
    {
        return $this->feedback;
    }

    public function loadFromForm(array $fields, array $files)
    {
        $fields['image_file'] = $files;
        $this->load($fields);
    }

    public function validate()
    {
        if (empty($this->name)){
            throw new InvalidArgumentException('Не переданно ФИО');
        }
        if (empty($this->phone)){
            throw new InvalidArgumentException('Не передан телефон');
        }
        if (empty($this->feedback)){
            throw new InvalidArgumentException('Не передан текст отзыва');
        }
        if (!preg_match('/^[а-яА-Я\-]+(\s[а-яА-Я]+){1,2}$/u', $this->name)){
            throw new InvalidArgumentException('ФИО может состоять тольто из символов русского алфавита');
        }    
        if (!preg_match('/^\+7\(\d{3}\)-\d{3}(-\d\d){2}$/', $this->phone)){
            throw new InvalidArgumentException('Введите телефон в формате: +7(XXX)-XXX-XX-XX');
        }  
        if (mb_strlen( $this->feedback) > 250){
            throw new InvalidArgumentException('Напишите свой отзыв, не более 250 символов');
        }  
        if (empty($this->image_file)){
            throw new InvalidArgumentException('Файл не загружен');
        }
        $allowedExtentions=['jpg', 'png', 'gif'];
        $extention = pathinfo($this->image_file['name'], PATHINFO_EXTENSION);
        if (!in_array($extention, $allowedExtentions)){
            throw new InvalidArgumentException("Загрузите файл с разрешением 'jpg', 'png', 'gif'");
        }
        if ($this->image_file['size']> 5*1024*1024){
            throw new InvalidArgumentException("Слишком большой файл, загрузите файл размером менее 5мб");
        }
    }
    public function save(): bool
    {
        $image_file = 'uploads/' . $this -> image_file['name'];

        // var_dump($this->image_file['tmp_name'], $image_file);
        // die();
       
        // if (!move_uploaded_file($this->image_file['tmp_name'], $image_file)){
        //     throw new InvalidArgumentException('Ошибка при загрузке файла');
        // }
        $fields = [
            'name' => $this->name, 
            'phone' => $this->phone,
            'feedback' => $this->feedback,
            'image_file' => $this->image_file['name'],
        ];
        return $this->insert($fields);
    }

} 






























