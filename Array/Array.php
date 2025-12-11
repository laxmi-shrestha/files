<?php
echo"<pre>";
$boys=array("ram","shyam","hari");
$girls=["sita","gita","rita"];
$age=10;
var_dump($boys);
var_dump($girls);
echo"The grop of all boys and girls are under same age is : $age";
echo"\n";
$mix_max=["ram","shyam",980,10.5,[1,2,3]];
$boys=array("ram","shyam","hari");
echo count($boys);
echo"\n";
echo sizeof($boys);
echo"\n";
echo count($mix_max);
echo"<pre>";

$count=count($boys);
for($i=0;$i<$count;$i++){
    echo"Hello " . $boys[$i].".\n";
}
echo"<br>";
echo"for value";
foreach($boys as $boy){
    echo"\n".$boy;
}
echo"<br>";
echo"for index";
foreach($boys as $key=> $boy){
    echo"\n $key=>$boy";
}
?>
<?php
echo"<pre>";
echo"Numeric Index Array\n";
$cities=[];
$cities="BRT";
$cities="Dharan";
print_r($cities);
?>