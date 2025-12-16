<?php
// class Fruit
// {
//   //Properties
//   public $name;
//   public $color;

//   //Methods
//   function setName($name)
//   {
//     $this->name = $name;
//   }
//   function getName()
//   {
//     return $this->name;
//   }
//   function setColor($color)
//   {
//     $this->color = $color;
//   }
//   function getColor()
//   {
//     return $this->color;
//   }
// }

// $apple = new Fruit();
// $apple->name = 'Apple';
// $apple->color = 'red';

// echo " I have an " . $apple->name . " which is " . $apple->color . " in color.";

// //This is use to check if an object belongs to that class
// var_dump($apple instanceof Fruit);


//Using Constructor

//Note: Constructor is a function inside the class that is call automatically when the object is created.
//Note:Destructor is a function inside the class that is called automatically at the end of the scipt.
class Car
{
  public $name;
  public $color;

  function __construct($name, $color)
  {
    $this->name = $name;
    $this->color = $color;

    echo "A new object is created!!";
  }
  function __destruct()
  {
    echo "The name of the car is ($this->name) and the color of the car is ($this->color). ";
  }
}
$car = new Car("BMW", "RED");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <a href="./accessModifiers.php">Access Modifiers</a>
  <a href="./inheritance.php">Inheritance</a>
  <a href="./polymorphism.php">Polymorphism</a>
  <a href="./Abstraction.php">Abstraction</a>
  <a href="./traits.php">Traits</a>
  <a href="./staticmethods.php">Static Methods</a>
  <a href="./practice.php">Practice</a>
</body>

</html>