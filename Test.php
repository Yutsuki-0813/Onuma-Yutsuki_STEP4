<?php
//配列の作成とアクセス
$fruits = array("apple", "orange", "cherry", "banana", "peach");

echo $fruits[0];

echo $fruits[2];

//連想配列
$students = array(
    "person" => array(
    array("name" => "John", "age" => 20),
    array("name" => "Jane", "age" => 22),
    array("name" => "Bob", "age" => 19)
    ),
);

echo $students["person"][1]["age"];

echo $students["person"][2]["age"];


//多次元配列
$class = array(
    "students" => array(
        array("name" => "John", "Math" => 85, "English" => 78),
        array("name" => "Jane", "Math" => 92, "English" => 88),
        array("name" => "Bob", "Math" => 74, "English" => 81)
    ),
);

echo $class["students"][0]["Math"];

echo $class["students"][1]["English"];


//配列操作
$numbers = array(3,1,4,1,5,9);

$numbers[] = 2;

unset($numbers[1]);

sort($numbers);

print_r($numbers);



//文字列関数
$string = "Hello, World";

$length = strlen($string);

echo "文字の長さは： $length\n";
//or echo strlen($srting)

$new_text = str_replace("World", "PHP", $string);

echo $new_text;

echo substr($string, 0, 5);
?>