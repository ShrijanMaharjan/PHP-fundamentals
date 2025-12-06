<!-- Inheritance vaneko chai aauta class le arko class ko properties inherit garnu ani afai naya properties ni hunasakxa 
Inheritance chai extends use garera garna milxa 

In inheritance final keyword is used so that:
->To prevent class inheritance
    We can write it as : final class Fruit{}
->To prevent overriding
    We can write it as : final public function ()

-->

<?php
class Fruits
{
  public $name;
  public $color;

  public function __construct($name, $color)
  {
    $this->name = $name;
    $this->color = $color;
  }

  protected function introduction()
  {
    echo "The fruit is $this->name and the color is ($this->color).";
  }
}
class Strawberry extends Fruits
{
  public $weight;
  //This is overriding in inheritance
  public function __construct($name, $color, $weight)
  {
    $this->name = $name;
    $this->color = $color;
    $this->weight = $weight;
  }
  public function message()
  {
    echo "Am I a fruit or a berry?";
    $this->introduction();
  }
}

$strawberry = new Strawberry("Strawberry", "Red", 23);
$strawberry->message();
echo "<br>";

//This is PHP constants
class Goodbye
{
  const BYE = "Thank you for understanding!";
}
echo Goodbye::BYE;
