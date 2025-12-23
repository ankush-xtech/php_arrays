<?php 

// echo "MINI PROJECT: User Dashboard Data Processor (REAL WORLD)";

$users = [
    ["id" => 1, "name" => "Ankush", "role" => "admin", "status" => "active", "salary" => 50000],
    ["id" => 2, "name" => "Rahul",  "role" => "user",  "status" => "inactive", "salary" => 30000],
    ["id" => 3, "name" => "Suman",  "role" => "admin", "status" => "active", "salary" => 55000],
    ["id" => 4, "name" => "Amit",   "role" => "user",  "status" => "active", "salary" => 28000],
    ["id" => 3, "name" => "Rohit",  "role" => "user",  "status" => "active", "salary" => 32000],
];



// ✅ Task 1: Get only ACTIVE users

$activeUsers = [];
foreach($users as $user){
    if($user['status'] === 'active'){
       $activeUsers[] = $user;
    }
}
// echo "<pre>";
// print_r($activeUsers);
// die();

// ✅ Task 2: Count users per role (only ACTIVE users)
$countByRole = [];
foreach($users as $user){
    if($user['status'] === 'active'){
        if(!empty($user['role'])){
            $role = $user['role'];

            if(!isset($countByRole[$role])){
                $countByRole[$role] = 0;
            }

            $countByRole[$role]++;
        }
    }
}

// foreach ($countByRole as $role => $count) {
//     echo $role . " => " . $count . "<br>";
// }


// ✅ Task 3: Total salary per role (only ACTIVE users)

$salaryByRole = [];
foreach($users as $user){
    if($user['status'] === "active"){
        if(!empty($user['salary'])){
             $role = $user['role'];
            $salary =$user['salary'];
            if(!isset($salaryByRole[$role])){
                $salaryByRole[$role] =0;
            }
            $salaryByRole[$role] += $salary;
        }
    }
}

// foreach ($salaryByRole as $role => $totalSalary) {
//     echo $role . " => " . $totalSalary . "<br>";
// }

// ✅ Task 4: Create a final dashboard summary array    
$dashboard = [
    "total_active_users" => 4,
    "role_counts" => [
        "admin" => 2,
        "user" => 2
    ],
    "salary_by_role" => [
        "admin" => 105000,
        "user" => 60000
    ]
];


// ✅ Task 4: Create a final dashboard summary array    

$totalActiveUsers = count($activeUsers);

$dashboard = [
    "total_active_users" => $totalActiveUsers,
    "role_counts" => $countByRole,
    "salary_by_role" => $salaryByRole
];

echo "<pre>";
print_r($dashboard);


?>