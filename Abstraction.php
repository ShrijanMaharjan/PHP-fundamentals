<!-- jaba hami chahanxam ki child class le kunai method implement garnai parxa vaney hami abstract class use garxam jasle chai child class lai force garxa ki tyo method implement garnai parxa -->

<?php
abstract class Shapes
{
  abstract public function area();
}
class Circle extends Shapes
{
  public function area()
  {
    echo 2 * 5;
  }
}
class Rectangle extends Shapes
{
  public function area()
  {
    echo "hi from area";
  }
}
$circle = new Circle();
$circle->area();
$rectangle = new Rectangle();
$rectangle->area();
