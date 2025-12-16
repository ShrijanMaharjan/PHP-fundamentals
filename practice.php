<?php
class Fruites
{
  protected $color = "Red";
}
class Apple extends Fruites
{
  function getColor()
  {
    return $this->color;
  }
}
$apple = new Apple();
echo $apple->getColor();
