<?php 

include 'db.php';

if(isset($_POST['submit'])) {
$stmt = $conn->prepare("
    INSERT INTO students 
    (name, subject1, subject2, subject3, subject4, subject5)
    VALUES (?, ?, ?, ?, ?, ?)
    ");
$stmt->execute([
    $_POST['name'],
    $_POST['subject1'],
    $_POST['subject2'],
    $_POST['subject3'],
    $_POST['subject4'],
    $_POST['subject5'],
]);
}
?>


<form action="" method="post">
    Name: <input type="text" name="name" required><br><br>

    Subject 1: <input type="number" name="subject1" required><br><br>
    Subject 2: <input type="number" name="subject2" required><br><br>
    Subject 3: <input type="number" name="subject3" required><br><br>
    Subject 4: <input type="number" name="subject4" required><br><br>
    Subject 5: <input type="number" name="subject5" required><br><br>

    <button type="submit" name="submit">Add Student</button>
</form>

<hr>

<?php

//fetch and display

$stmt = $conn->query("SELECT * FROM students");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $total = $row['subject1'] +
             $row['subject2'] +
             $row['subject3'] +
             $row['subject4'] +
             $row['subject5'];

        $percentage = $total / 5;

        if ($percentage >= 80) {
            $grade = "A";
        } else if ($percentage >= 60) {
            $grade = "B";
        } else if ($percentage >= 40) {
            $grade = "C";
        } else {
            $grade = "Fail";
        }

        echo "Name: " . $row['name'] . "<br>";
        echo "Total Marks: " . $total . "<br>";
        echo "Percentage: " . $percentage . "%<br>";
        echo "Grade: " . $grade . "<br><hr>";
}
?>