<!-- In php only single inheritance is possible but if a class needs to inherit multiple behaviours as multiple inheritance trait is used -->
<?php

trait message1
{
  public function message1()
  {
    echo "Hello from message 1";
  }
}
trait message2
{
  public function message2()
  {
    echo "Hello from message 2";
  }
}
class message
{
  use message1, message2;
}

$message = new message();
$message->message1();
$message->message2();
