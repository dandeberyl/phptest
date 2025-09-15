<?php
namespace App\Shapes;

interface Shape {
    public function area(): float;
}

trait Colorful {
    protected string $color = "purple";

    public function setColor(string $color) {
        $this->color = $color;
    }

    public function getColor(): string {
        return $this->color;
    }
}

abstract class BaseShape implements Shape {
    use Colorful;

    protected float $size; 

    public function __construct(float $size) {
        $this->size = $size;
    }

    abstract public function area(): float;
}

class Square extends BaseShape {
    public function area(): float {
        return $this->size * $this->size;
    }
}

class Circle extends BaseShape {
    public function area(): float {
        return pi() * pow($this->size, 2);
    }
}

namespace App;

use App\Shapes\Square;
use App\Shapes\Circle;

$square = new Square(5);
$square->setColor("red");

$circle = new Circle(3);
$circle->setColor("blue");

// Polymorphism
$shapes = [$square, $circle];

foreach ($shapes as $shape) {
    echo get_class($shape) 
        . " | Color: " . $shape->getColor() 
        . " | Area: " . $shape->area() 
        . PHP_EOL;
}
