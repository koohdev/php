<!-- 
  Commenting out HTML for now, but this is how we can display content on a web page.
  
  <h1>Hello World!</h1>
  
  <style>
    h1 {
        color: "blue";  /* Styling the h1 tag */
    }
  </style>

  <script>
    alert("Hello World"); /* Displaying a JavaScript alert */
  </script>
-->

<?php
// The following two lines are commented out but are used to output "Hello World" in PHP
// echo "Hello World";
# echo "Hello World";  // Alternative commenting style

// Note that comments in PHP are ignored by the browser and server

?>

<!-- Hello -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- Basic HTML structure to display the PHP content -->

    <h1><!--This is my first PHP page</h1> <!--Commented out H1 title-->

        <?php
        // Outputting text in bold with line break
        echo "<b>Hello my name is John</b><br>";

        // Basic PHP Variable Example
        $a = 5; // Integer value
        $b = "Hello, World!"; // String value
        $c = 3.14; // Float value
        $d = true; // Boolean value
        $e = null; // Null value
        $f = fopen("php_practice.txt", "r"); // File resource (open file for reading)
        
        // Uncomment below lines to view variable details using var_dump
        // var_dump($a);
        // var_dump($b);
        // var_dump($c);
        // var_dump($d);
        // var_dump($e);
        // var_dump($f);
        ?>

        <!-- Displaying string manipulation and file functions -->
        <h2>PHP String Manipulation</h2>
        <?php
        // Demonstrating PHP string functions
        
        // strlen() - Returns the length of the string
        echo "Length of 'John Cruz': " . strlen("John Cruz") . "<br>";

        // str_word_count() - Counts the number of words in a string
        echo "Word count of 'Hello my name is John': " . str_word_count("Hello my name is John") . "<br>";

        // strpos() - Finds the position of a substring within a string
        echo "Position of 'Cruz' in 'John Cruz': " . strpos("John Cruz", "Cruz") . "<br>";

        // strtoupper() - Converts string to uppercase
        echo "Uppercase version of 'hello': " . strtoupper("hello") . "<br>";

        // strtolower() - Converts string to lowercase
        echo "Lowercase version of 'HELLO': " . strtolower("HELLO") . "<br>";

        // str_replace() - Replaces part of a string with another string
        echo "Replace 'Cruz' with 'Manaloto': " . str_replace("Cruz", "Manaloto", "John Cruz") . "<br>";

        // strrev() - Reverses a string
        echo "Reversed string of 'John Cruz': " . strrev("John Cruz") . "<br>";

        // trim() - Removes whitespaces from the start and end of a string
        echo "Trimmed string of '  Hello Love!  ': '" . trim("  Hello Love!  ") . "'<br>";

        // Explode - Splits a string by a delimiter
        $array = explode("o", "Hello Love!");
        echo "Exploded 'Hello Love!' by 'o': ";
        print_r($array);
        echo "<br>";
        ?>

        <h2>PHP Mathematical Operations</h2>
        <?php
        // PHP mathematical functions
        
        // pi() - Returns the value of pi
        echo "The value of pi: " . pi() . "<br>";

        // min() - Returns the smallest number
        echo "Minimum value from (5, 1, 3, 2): " . min(5, 1, 3, 2) . "<br>";

        // max() - Returns the largest number
        echo "Maximum value from (5, 1, 3, 2): " . max(5, 1, 3, 2) . "<br>";

        // abs() - Returns the absolute value
        echo "Absolute value of -10: " . abs(-10) . "<br>";

        // sqrt() - Returns the square root
        echo "Square root of 16: " . sqrt(16) . "<br>";

        // round() - Rounds a floating point number
        echo "Rounded value of 3.45: " . round(3.45) . "<br>";
        ?>

        <h2>Random Number Generation</h2>
        <?php
        // rand() - Generates a random integer within the specified range
        echo "Random number between 5 and 10: " . rand(5, 10) . "<br>";
        ?>

        <h2>PHP Data Type Functions</h2>
        <?php
        // Checking for data types using PHP_INT_MAX, PHP_FLOAT_MAX, etc.
        echo "PHP Integer Max: " . PHP_INT_MAX . "<br>";
        echo "PHP Integer Min: " . PHP_INT_MIN . "<br>";
        echo "PHP Integer Size: " . PHP_INT_SIZE . "<br>";

        echo "Is the value '25' an integer? " . is_int(25) . "<br>";  // Check if it's an integer
        echo "Is the value '3.14' a float? " . is_float(3.14) . "<br>";  // Check if it's a float
        ?>

        <h2>More Examples</h2>
        <?php
        // Example of a string with escape characters
        echo "Display $a Eggs";  // Simple variable inside a string
        echo "<br>";

        // Example of a string with escape characters
        echo "John \$Bay\" Cruz";  // Showing escape characters like backslash and double quotes
        ?>

        <h2>PHP Constants</h2>
        <?php
        // Define a constant and print it
        define("MY_CONSTANT", "This is a constant value");
        echo MY_CONSTANT . "<br>";
        ?>

        <h2>Basic PHP Functions with Parameters</h2>
        <?php
        // Function that adds two numbers
        function addNumbers($num1, $num2)
        {
            return $num1 + $num2;
        }

        echo "Sum of 10 and 5 is: " . addNumbers(10, 5) . "<br>";

        // Function that returns a greeting
        function greetUser($name)
        {
            return "Hello, $name!";
        }

        echo greetUser("John") . "<br>";
        ?>

</body>

</html>