<?php
$age = "20";
if (is_numeric($age)) {
  $voteable = "Input is not a number";
} else {
  $voteable = ($age < 18) ? "Too young" : "Old enough";
}
echo"$voteable";
?>