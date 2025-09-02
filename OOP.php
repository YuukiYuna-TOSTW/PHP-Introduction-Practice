<?php
// class declaration
class PersonBase
{
}

// object instantiation
$personBase = new PersonBase();

// class properties and constructor
class PersonWithProps
{
   protected $firstName;
   protected $lastName;
   public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
   }
}

// Constructor Property Promotion (PHP 8)
class PersonPromoted
{
    public function __construct(protected $firstName, protected $lastName)
    {
    }
}

// Getter and Setter
class PersonWithGetterSetter
{
    private $name;

    public function setName($name){
        if(!is_string($name)){
            throw new Exception('$name must be a string!');
        }
        $this->name = $name;
    }

    public function getName(){
        return $this->name;
    }
}

// Readonly properties (PHP 8.1)
class PersonReadonly
{
    public function __construct(
        public readonly string $firstName,
        public readonly string $lastName
    ) {
    }
}

// static constructor
class PersonStatic
{
    public function __construct(public $firstName, public $lastName) {}
    public static function create(...$params) {
        return new self(...$params);
    }
}
$personStatic = PersonStatic::create('Mike', 'Taylor');

// Static Method
class Greeting {
  public static function welcome() {
    echo "Hello World!";
  }
}

// Call static method
Greeting::welcome();

// Static method call in constructor
class GreetingWithConstructor {
  public static function welcome() {
    echo "Hello World!";
  }

  public function __construct() {
    static::welcome();
  }
}
new GreetingWithConstructor();

// Static constant
class Connection
{
  const MAX_USER = 100;
}
echo Connection::MAX_USER; // 100

// class inheritance
class Customer extends PersonWithGetterSetter
{
    public function name()
    {
        echo 'Override method';
    }
}

// self keyword reference current class (not modify by inheritance late binding like static will be)
Greeting::welcome();

// Interface
interface Animal {
  public function makeSound();
}

class Cat implements Animal {
  public function makeSound() {
    echo "Meow";
  }
}
$animal = new Cat();
$animal->makeSound();

// Trait (mix-in)
trait HelloWorld {
    public function sayHello() {
        echo 'Hello World!';
    }
}

class Greetings {
    use HelloWorld;
}
$object = new Greetings();
$object->sayHello();