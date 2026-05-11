<?php
/*
    # Student Marks System

    $students = [
        "Ayush" => [32, 40, 35, 38, 32],
        "Anurag" => [52, 45, 55, 43, 38],
        "Ankit" => [72, 84, 75, 62, 79],
        "Avi" => [82, 80, 85, 86, 92],
        "Bikash" => [72, 50, 65, 49, 54]
    ];

    foreach ($students as $name => $marks){
        $totalMarks = 0;
        $subjectCount = count($marks);

        # Total Marks
        foreach ($marks as $mark){
            $totalMarks += $mark;
        }

        # Percentage
        $percentage = $totalMarks /$subjectCount;

        if($percentage >= 80){
            $grade = "A";
        }elseif ($percentage >= 60){
            $grade = "B";
        }elseif ($percentage >= 40){
            $grade = "C";
        }else {
            $grade = "Fail";
        }

        echo "Name: $name<br>";
        echo "Total Marks: $totalMarks<br>";
        echo "Percentage: " . round($percentage, 2) . "%<br>";
        echo "Grade: $grade<br>";
        echo "<hr>";

    }
*/

$students = [
    "Ayush" => [44, 55, 16 , 22, 18],
    "Anurag" => [50, 48, 93, 62, 52],
    "Avi" => [40, 58, 63, 52, 72],
    "Anki" => [60, 78, 83, 92, 32],
    "Ashu" => [80, 88, 84, 88, 92]
];

foreach($students as $name => $marks){
    $totalMarks = 0;
    $subjectCount = count($marks);

    # marks total
    foreach ($marks as $mark){
        $totalMarks +=$mark;
    }

    # precent clac
    $percentage = $totalMarks / $subjectCount;

    if($percentage >= 80){
        $grade = "A";
    }elseif($percentage >=60){
        $grade = "B";
    }elseif($percentage >=40){
        $grade = "C";
    }else{
        $grade = "Fail";
    }
    
    echo "Name: $name<br>";
    echo "Total Marks: $totalMarks<br>";
    echo "Percentage: " . round($percentage,2) ."%<br>";
    echo "Grade: $grade<br>";
    echo "<hr>";
}


?>
