<?php

class Vehicle
{
    public function __construct(
        protected string $brand,
        protected int $year
    ) {}

    public function getInfo(): string
    {
        return "{$this->brand} ({$this->year})";
    }

    public function startEngine(): string
    {
        return "runned";
    }
}

class Car extends Vehicle
{
    public function __construct(
        string $brand,
        int $year,
        private int $doors = 4
    ) {
       
        parent::__construct($brand, $year);
    }

   
    public function startEngine(): string
    {
        return parent::getInfo() . "start";
    }

    public function getDoors(): int
    {
        return $this->doors;
    }
}

$car = new Car("Toyota", 2024, 4);
echo $car->getInfo() . PHP_EOL;     
echo $car->startEngine() . PHP_EOL; 
echo $car->getDoors() . PHP_EOL;