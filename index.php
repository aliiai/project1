<?php

// $age = 27;
// echo $name;
// echo $age
// $x = 2;
// $y = 2;
// $z = 2;
// $x = $y = $z = 2;
// $y = 5;
// $z = $y;
// echo $z ;


// $name = "ali"; //string
// $age = 28; // int
// $price = 50.50; //float
// $isActive = flase // boolean

// scalar
// 1 int
// 2 string
// 3 bool
// 4 float


// compound types
// 1 array
// 2 object


// special 
// 1 null 
// 2 resource

// system types 
// 1 mixed
// 2 callable
// 3 void 
// 4 itreble
// 5 never



// $name = 'ahmed';
// echo "my name is $name"



// $names = ["ali" , "ahmed" , "mohamed" , ""];
// $colors = ["red" , "blue"];

// echo $names[2]


// $car = new stdclass();
// $car->color = "red";
// $car->model = 2026;
// $car->name = "pm";

// echo $car->color;
// echo $car->model;
// echo $car->name;



// $name = null;

// $name2 = "";
// $num = ;



// echo var_dump($num)

// $names = ["ali" , 
// "ahmed" ,
//  "mohamed" ,
//   2 ,
//    true ,
//     30.50 ,
//      ["mahmoud" , 12]];

// echo $names[6][0]




//  + - * / % = == === != !== && || ! 
// $num1 = "2";
// $num2 = 2;
// $result = $num1 = ;

// echo $num1 * $num2;
// echo var_dump($num1);
// echo $num1 = $num2

//  + - * / % = == === != !== && || ! >=
// $num1 = 2;
// $num2 = 2;
// $num3 = 5;


// if ($score >= 90) {
    // echo "exellent";
    // }elseif($score >= 80){
        // echo "very good";
        // }elseif($score >= 50){
            //     echo "good";
            // }else{
                //      echo "failed";
                // }
                
                
                
                // if($num1 == 20){
                // if($num2 == 25){
                //     echo "hi";
                // }
                // }
                
                // switch($day){
                //     case "sut":
                //     echo "sut";
                //     break;
                
                //     case "sun":
                //     echo "sun"; 
                //     break;
                
                //     default:
                //     echo "sdfgd"; 
                // }
                







// $num1 = 2;
// $result = "";


// $result = $num1 == 4 ? 4 : "no";

// echo $result;









// $names1 = ["name" => "ali"];
// $names2 = ["name" => "mena" , "age" => 34];

// $names3 = $names1 + $names2;

// echo $names3




// for ($i = 6; $i >= 5 ; $i++ ) {
// echo $i;
// }


// $names = ["ali" , "ahmed" , "mohammed"];

// foreach ($names as $name) {
// echo $name ."\n";
// }


// $names2 = [4,5,6];

    // $countNames = count($names);
// $newNames = array_push($names, 4);
// $newNames = array_push($names, 4);
// $newNames = array_unshift($names, 4);
// $newNames = array_pop(3);

// $newNames = array_pop($names);
// $newNames = array_shift($names);
// $newNames = array_merge($names1 , $names2);
// print_r($newNames);
// print_r($names);

// $num = in_array(3,$names1);
// $num = array_reverse($names1);
// $num = array_sum($names1);
// $num = array_filter($names1);
// sort($names1);
// rsort($names1);
// $names1 = [1,2,3,8,7,5,6,4];
// $names2 = [1,2,3,8,7,5,6,4];
// $names3 = [...$names1 , ...$names2];
// print_r($names3);
// echo $num;


// $name = "ali";

// function add(){
// $name = "mohamed";
// echo $name;
// }
// $result = fn($a,$b) => $a+$b;

// add();
// echo $result(34,6)




$tasks = [
    [
        "id" => 1,
        "title" => "study php",
        "priority" => "high",
        "hours" => 3,
        "completed" => true,
    ],
    [
        "id" => 2,
        "title" => "study sql",
        "priority" => "medium",
        "hours" => 2,
        "completed" => false,
    ],
    [
        "id" => 3,
        "title" => "study laravel",
        "priority" => "low",
        "hours" => 6,
        "completed" => false,
    ],
    [
        "id" => 4,
        "title" => "study html",
        "priority" => "high",
        "hours" => 8,
        "completed" => true,
    ],
    [
        "id" => 5,
        "title" => "study css",
        "priority" => "medium",
        "hours" => 6,
        "completed" => true,
    ],
    [
        "id" => 6,
        "title" => "study js",
        "priority" => "low",
        "hours" => 3,
        "completed" => false,
    ],
    
];

function displayTasks($tasks){
foreach($tasks as $task){

$status = $task["completed"] ? "copleted" : "pending";

echo $task["id"] . "\n";
echo $task["title"] . "\n";
echo $task["priority"] . "\n";
echo $task["hours"] . "\n";
echo $status . "\n";
}
};

// displayTasks($tasks)



function findTaskindex($tasks, $id){
foreach($tasks as $index => $task){
if ($task["id"] === $id) {
    return $index;
}
}
return null;
}




function addTask($tasks, $id ,$title, $hours, $priority){
$priorities = ["high" , "medium", "low"];

if (!in_array($priority , $priorities)) {
   return $tasks;
}


$newTask = [
    "id" => $id,
    "title" => $title,
    "hours" => $hours,
    "priority" => $priority,
    "completed" => false,
];

array_push($tasks, $newTask);
return $tasks;
}


$tasks = addTask($tasks,7 , "study web", 5, "high");

print_r($tasks);



function updateTask($tasks, $id ,$title, $hours, $priority){
$index = findTaskindex($tasks, $id);
if ($index === null) {
    return $tasks;
}

if (!in_array($priority , ["high", "medium", "low"])) {
   return $tasks;
}

$tasks[$index]["title"] = $title;
$tasks[$index]["hours"] = $hours;
$tasks[$index]["priority"] = $priority;
return $tasks;
};

// $tasks = updateTask($tasks, 1 ,"ali", 56, "medium");
// print_r($tasks)



function deleteTask($tasks, $id){
$index = findTaskindex($tasks, $id);
if ($index === null) {
    return $tasks;
}

unset($tasks[$index]);
return array_values($tasks);

}

// $tasks = deleteTask($tasks, 1);
// print_r($tasks);




function toggleTaskStatus($tasks, $id){
$index = findTaskindex($tasks, $id);
if ($index === null) {
    return $tasks;
}

$tasks[$index]["completed"] = !$tasks[$index]["completed"];
return $tasks;
}

// $tasks = toggleTaskStatus($tasks, 1);
// print_r($tasks);







?>












