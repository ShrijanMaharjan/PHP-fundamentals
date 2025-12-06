<!--
There are three access modifiers:
  public:can be accessed from anywhere
  protected: can be accessed inside the class and the class derived from it
  private:can be accessed only inside the class or else it causes error

 -->

<!-- Note: For public Example -->
<?php
class Fruit
{
  public $name;
}
$apple = new Fruit();
$apple->name = "Apple";
echo $apple->name;
?>

<!-- Note: For private Example -->
<?php
class Carr
{
  private $name;
  function setName($name)
  {
    $this->name = $name;
  }
  function getName()
  {
    return $this->name;
  }
}
$volvo = new Carr();
$volvo->setName("Volvo");
echo $volvo->getName();
?>

<!-- Note: For protected Example -->
<?php

class Animal
{
  protected $type = "German Shepard";
}
class Dog extends Animal
{
  function getType()
  {
    return $this->type;
  }
}
$animal = new Dog();
echo $animal->getType();
