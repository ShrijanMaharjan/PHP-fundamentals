<?php
class Shape
{
  public function area()
  {
    return 0;
  }
}
class Rectangle extends Shape
{
  public function area()
  {
    echo "Hello";
  }
}
$rectangle = new Rectangle();
echo $rectangle->area();
