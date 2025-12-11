
<?php
// First loop: print numbers from 1 to 10
for($i = 1; $i <= 10; $i++) {
    echo "$i ";
}

echo "Continue:";

// Second loop: skip printing 2
for($i = 1; $i <= 10; $i++) {
    if($i == 2) {
        continue;
    }
    echo "$i ";
}

echo "Break:";

// Third loop: stop when i reaches 9
for($i = 1; $i <= 10; $i++) {
    if($i == 9) {
        break;
    }
    echo "$i ";
}
?>