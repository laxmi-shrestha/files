

<?php
// Define variables
$name1 = "ram";
$name2 = "shyam";
$pname1 = ["ram", "shyam"];
$random = "  Hello World  ";

// Debug output
var_dump($name1);
var_dump($name2);
print_r($name2);
echo "<br>" . $name1 . "<br>";
echo "<br>" . $pname1[0] . "<br>";

// Concatenation
echo "<pre>";
echo "--Concatenation--\n";
$first_name = "Laxmi";
$last_name = "shrestha";
$full_name = $first_name . " " . $last_name;
echo $full_name;

// Interpolation
echo "<pre>";
echo "--Interpolation--\n";
echo "<br>Hello $full_name<br>";

// Finding length
echo "<pre>";
echo "--Finding length--\n";
echo strlen($full_name) . "<br>";

// Trimming examples
echo "--Trimming--<br>";
$random_rt = rtrim($random);
echo "Right Trim Length: " . strlen($random_rt) . "<br>";

$random_lt = ltrim($random);
echo "Left Trim Length: " . strlen($random_lt) . "<br>";

$random_t = trim($random);
echo "Full Trim Length: " . strlen($random_t) . "<br>";

// Finding character position
$fruit = "dragon apple";
$char = 'a';
$pos = strpos($fruit, $char, 4);
echo "The character '$char' is at index: $pos<br>";

// Checking if 'q' exists in 'apple'
echo "--Finding if 'q' exists in 'apple'--<br>";
if (strpos('apple', 'q') !== false) {
    echo "q exists<br>";
} else {
    echo "q doesn't exist<br>";
}

// String reversal
$string = "orange";
$str1 = strrev($string);
echo "<br>Reversed string: $str1<br>";

// Palindrome check
echo "--Checking whether the string is palindrome--<br>";
$string = "madam";
$mad_rev = strrev($string);
if (strcmp($string, $mad_rev) === 0) {
    echo "<br>$string is a palindrome<br>";
} else {
    echo "<br>$string is not a palindrome<br>";
}

// Exploding a string into array
$users = "ram,shyam,hari,sita,gita";
echo "<pre>";
echo "--Exploded Users--<br>";
print_r(explode(",", $users));

// Exploding a string into array
$users = "ram shyam hari sita gita";
echo "<pre>";
echo "--Exploded Users--<br>";
print_r(explode(" ", $users));

$message=["Hello","students","How","are","you"];
$message_string=implode(':',$message);
echo $message_string;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Find Largest and Smallest</title>
</head>
<body>
  <script>
    var numbers = [45, 65, 87, 86, 74, 97, 81, 46, 76, 49];

    function myFunction() {
      numbers.sort(function(a, b) {
        return a - b;
      });

      document.write('Largest number is ' + numbers[numbers.length - 1] + '<br>');
      document.write('Smallest number is ' + numbers[0]);
    }

    myFunction();
  </script>
</body>
</html>