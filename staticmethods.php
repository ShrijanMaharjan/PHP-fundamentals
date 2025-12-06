<!-- Static method call garna object chaidaina sidhai call garna milxa class bata -->

<?php

class greeting
{
  //static properties
  public static $pi = 3.14;
  //static method
  public static function welcome()
  {
    echo " Welcome";
  }
  public function __construct()
  {
    self::welcome();
  }
}
echo greeting::$pi;

new greeting();
