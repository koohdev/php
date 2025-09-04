<!-- Hello World!

<h1>Hello World!</h1>

<style>
    h1 {
        color:"blue";
    }
</style>

<script>
    alert("Hello World");
</script>
-->
<?php
// echo "Hello World";
#  echo "Hello World";
?>

<!--Hello -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1><!--This is my first PHP page</h1>

    <?php echo "<b>Hello my is John</b><br>";

    // aZ09_
    /*$a = 5;
    var_dump($a);

    //var_dump("John");
    //var_dump(3.14);
    //var_dump(true);
    //var_dump([1,2,3]);
    //var_dump(null);
    */

    //global
    $a = 5;

    //echo $a."<br>"
    
    //function test(){
    // $a = 0; //local
    //static $a = 0; //static
    // echo $a."<br>";
    //$a++;
    // }
    
    //test();
    //test();
    
    //echo("Hello<br>"),echo("Hello<br>"),echo("Hello<br>");
    // echo  "World!<br>",echo  "World!<br>",echo  "World!<br>";
    //print("Hello<br>");
    //print "World!,br>";
    
    // $a = 5;
    //echo "$a Eggs";
    
    $a = "John Cruz";
    $b = -5;
    $c = 3.14;
    $d = false;
    $e = null;
    $f = fopen("php_practice", "r");

    //var_dump ($a);
    //echo '<br>';
    //var_dump ($b);
    //echo '<br>';
    //var_dump ($c);
    //echo '<br>';
    //var_dump ($d);
    //echo '<br>';
    //var_dump ($e);
    //echo '<br>';
    //var_dump ($f);
    //echo '<br>';
    //var_dump ($g);
    //echo '<br>';
    //var_dump ($h);
    //echo '<br>';
    

    //echo strlen($a); "<br>";
    //echo str_word_count($a), "<br>";
    //echo strpos($a, "Cruz"), "<br>";
    //echo strtoupper($a), "<br>";
    //echo strtolower($a), "<br>";
    //echo str_replace("Cruz ", "Manaloto", $a),
    //"<br>";
    //echo strrev($a), "<br>";
    //echo trim("Hello Love! "), "<br>";
    //var_dump(explode("o","Hello Love!"));
    
    //echo var_dump("Hello" . "World!");
    //$x = "Hello";
    //$y = "World";
    
    //echo "$x  $y"; <br>";
    
    //echo "John \$Bay\" Cruz";
    
    $a = 5;
    $b = 3.14;
    $c = "25";

    //cho PHP_INT_MAX, "<br>";
    //ho PHP_INT_MIN, "<br>";
    //ho PHP_INT_SIZE, "<br>";
    
    //ho is_int($c) "<br>";
    
    //ho PHP_FLOAT_MAX, "<br>";
    //ho PHP_FLOAT_MIN, "<br>";
    //ho PHP_FLOAT_DIG, "<br>";
    //cho PHP_FLOAT_EPSILON, "<br>";
    
    //echo pi();
    
    //echo min(5,1,3,2)
    //echo max(5,1,3,2)
    
    //echo abs(-10);
    
    //echo sqrt(16);
    
    //echo round(3.45);
    
    echo rand(5, 10);

    //casting
    $a = (string) 5;

    // Casting to integer
    $var = "123.45";
    $intVar = (int) $var;  // 123
    echo $intVar . "\n";

    // Casting to float
    $var = "123.45";
    $floatVar = (float) $var;  // 123.45
    echo $floatVar . "\n";

    // Casting to string
    $var = 123;
    $stringVar = (string) $var;  // "123"
    echo $stringVar . "\n";

    // Casting to boolean
    $var = 0;
    $boolVar = (bool) $var;  // false
    var_dump($boolVar);

    $var2 = 1;
    $boolVar2 = (bool) $var2;  // true
    var_dump($boolVar2);

    // Casting to array
    $var = "Hello";
    $arrayVar = (array) $var;  // ["Hello"]
    print_r($arrayVar);

    // Casting to object
    $var = ["name" => "John", "age" => 30];
    $objectVar = (object) $var;
    echo $objectVar->name . "\n";  // John
    
    // Casting to unset (null)
    $var = "some value";
    $var = (unset) $var;  // $var becomes NULL
    var_dump($var);



    // Define variables with different types
    $a = (int) 'Jerry';             // string
    $b = (int) 5;                   // integer
    $c = (int) 4.5;                 // float (decimal number)
    $d = (int) true;                // boolean true
    $e = (int) null;                // null (no value)
    
    // Open a file resource in read mode (make sure the file exists)
    $f = fopen('php_practice', 'r'); // resource type (handle to an open file)
    
    // Use var_dump() to display type and value of each variable
    
    var_dump($a);
    // Output: string(5) "Jerry"
    // Explanation: string of length 5 with value "Jerry"
    
    var_dump($b);
    // Output: int(5)
    // Explanation: integer value 5
    
    var_dump($c);
    // Output: float(4.5)
    // Explanation: floating point number 4.5
    
    var_dump($d);
    // Output: bool(true)
    // Explanation: boolean true; if cast to int, true equals 1
    
    var_dump($e);
    // Output: NULL
    // Explanation: null means no value or empty
    
    var_dump($f);
    // Output: resource(5) of type (stream)
    // Explanation: resource is a special variable holding external resource, like a file handle.
    // The number (5) is an internal ID assigned by PHP
    
    // To see why true is int(1), try this:
    var_dump((int) $d);
    // Output: int(1)
    // Explanation: true cast to int becomes 1, false would become 0
    

    // Define a constant
    define("SITE_NAME", "My Awesome Website");

    // Use the constant
    echo SITE_NAME;  // Output: My Awesome Website
    class MyClass
    {
        const VERSION = "1.0";
    }



    // Accessing the constant
    echo MyClass::VERSION;  // Output: 1.0
    

    // constants if else shit
    define("MAX_USERS", 100);

    if (MAX_USERS > 50) {
        echo "We can handle a large number of users!";
    }

    define("SITE_NAME", "My Awesome Website");

    function test()
    {
        echo SITE_NAME;
    }

    test();  // Output: My Awesome Website
    
    $x = 5;        // Initialize $x with some value
    $x = $x + 10;  // Add 10 to $x
    $x += 10;      // Another way to add 10 to $x (same as above)
    
    echo $x;       // Output the current value of $x
    
    var_dump(5 == "5");    // true (values equal, type ignored)
    var_dump(5 === "5");   // false (different types)
    var_dump(5 === 5);     // true (same type and value)
    
    var_dump(5 != 10);     // true (not equal)
    var_dump(5 <> 5);      // false (equal)
    
    var_dump(5 !== "5");   // true (not identical)
    var_dump(5 !== 5);     // false (identical)
    
    var_dump(10 > 5);      // true (greater than)
    var_dump(3 < 5);       // true (less than)
    var_dump(5 >= 5);      // true (greater than or equal)
    var_dump(3 <= 2);      // false (less than or equal)
    
    echo 5 <=> 10 . "\n";  // -1 (5 is less than 10)
    echo 10 <=> 10 . "\n"; // 0  (equal)
    echo 15 <=> 10 . "\n"; // 1  (15 is greater than 10)
    
    $x = 5;
    $y = $x++;  // Post-increment: assign $y = 5, then $x becomes 6
    
    echo "x = $x\n";  // 6
    echo "y = $y\n";  // 5
    
    $x = 5;            // Reset $x
    $y = ++$x;         // Pre-increment: increment $x to 6, then assign $y = 6
    
    echo "x = $x\n";  // 6
    echo "y = $y\n";  // 6
    

    $x = 5;
    $y = 10;

    // Logical AND
    var_dump($x > 0 && $y > 5);   // true
    var_dump($x > 10 && $y > 5);  // false
    
    // Logical OR
    var_dump($x > 0 || $y < 5);   // true
    var_dump($x < 0 || $y < 5);   // false
    
    // Logical NOT
    var_dump(!($x > 0));           // false
    var_dump(!($x < 0));           // true
    
    // Logical XOR
    var_dump($x > 0 xor $y > 5);  // false (both true)
    var_dump($x > 10 xor $y > 5); // true  (only one true)
    



    ?>
</body>
</html>