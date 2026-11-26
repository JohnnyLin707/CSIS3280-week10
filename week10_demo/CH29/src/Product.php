<?php

namespace CSIS3280;

class Product
{
    private int $id;
    private string $description;
    private float $price;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    public static function validate(): Array
    {
        $errors = [];

        $description = filter_input(INPUT_POST, 'description');
        if(empty($description)){
            $errors[] = 'Please enter description';
        }
        $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT,
        FILTER_FLAG_ALLOW_FRACTION);
        if(empty($price)){
            $errors[] = 'Please enter the price';
        }

        return $errors;
    }
}