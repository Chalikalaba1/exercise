<?php
//whole number
$a = 15;
echo $a;

echo"<br><br>";
//Float
$price= 4.566;
echo $price;

echo"<br><br>";

//strings
$name = "Kalaba";
echo $name;

echo"<br><br>"

//Bolean
$chanda = false;

echo $chanda;

//array
$kalabas= array("mitche","lerato","Rachel");
print_r($kalabas);

echo"<br><br>";
 
//Class
class Books {
public $history="Shaka";
public $Maths= "Mukuyamba";

public function study(){
    echo "He is studying".$history;
}
public function jobbing(){
    echo "He is studdying:".$Maths;
}

}
$mandingo=new Person();
$mandingo.study;
$mandingo.jobbing;

echo "<br><br>";

//
$family=null;

echo $family;

echo "<br><br>";

//Std
$vegitables=new veg();
$vegitables->leafy="carbage";
$vegitables->curvely="Carrots";
$vegitables->tubers="sweet potatoes";

print_r($vegitables);

//function

function Divide (a,b){
    $did =$a/$b;
    echo $did;
};
Divide(20,5);



//equal 
$name=15;
$last=20;



if($name==$last){
    echo "You are my Guy";
}
else{
    echo"You are Nigga";
}















?>