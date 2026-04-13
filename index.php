<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm Exam</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
        }
    </style>
</head>

<body>

    <?php

    // 3. fetchAll()
// selecting all the records from Visits table
    $query = "SELECT * FROM Visits";
    $stmt = $pdo->prepare($query);

    // execute the sql statement
    if ($stmt->execute()) {
        // print the fetched results in a formatted manner
        echo "<pre>";
        print_r($stmt->fetchAll());
        echo "</pre>";
    }

    // 4. fetch() 
// we select a specific treatment record, for instance, treatment_id = 1
    $query = "SELECT * FROM Treatments WHERE treatment_id = 1";

    $stmt = $pdo->prepare($query);

    if ($stmt->execute()) {
        // fetch the single row of data
        $treatment1 = $stmt->fetch();
        echo "<pre>";
        print_r($treatment1);
        echo "</pre>";
    }

    // 5. join tables
// joining Treatments, Visits, Students, and Medicines tables
// we use aliases (AS) to distinguish between columns with the same name (like Students.name and Medicines.name)
    $query = "SELECT 
            Students.name AS student_name,
            Visits.visit_date,
            Visits.symptoms,
            Medicines.name AS medicine_name,
            Treatments.dosage
          FROM Treatments
          JOIN Visits ON Treatments.visit_id = Visits.visit_id
          JOIN Students ON Visits.student_id = Students.student_id
          JOIN Medicines ON Treatments.medicine_id = Medicines.medicine_id";

    $stmt = $pdo->prepare($query);
    if ($stmt->execute()) {
        echo "<pre>";
        print_r($stmt->fetchAll());
        echo "</pre>";
    }

    // 6. join tables with filtering
// we are joining Treatments, Visits, Students, and Medicines tables
// we apply a filtering condition using WHERE and a placeholder (?) for security
    $query = "SELECT 
            Students.name AS student_name,
            Students.grade_level,
            Visits.visit_date,
            Visits.symptoms,
            Medicines.name AS medicine_name,
            Treatments.dosage
          FROM Treatments
          JOIN Visits ON Treatments.visit_id = Visits.visit_id
          JOIN Students ON Visits.student_id = Students.student_id
          JOIN Medicines ON Treatments.medicine_id = Medicines.medicine_id
          WHERE Students.grade_level = ?";


    $stmt = $pdo->prepare($query);


    $filterParam = "10th Grade";

    if ($stmt->execute([$filterParam])) {

        echo "<pre>";
        print_r($stmt->fetchAll());
        echo "</pre>";
    }

    // 7. insert 
// write an SQL INSERT query to add a new record into the Students table
// we specify the columns (name, grade_level) and use ? placeholders for the values
    $query = "INSERT INTO Students (name, grade_level) VALUES (?, ?)";

    $stmt = $pdo->prepare($query);

    // execute the statement, passing an array of values that correspond to the ? placeholders
    $executeQuery = $stmt->execute(["David Smith", "12th Grade"]);

    // evaluate if the query executed successfully and output the result
    if ($executeQuery) {
        // Success
    } else {
        // Failed
    }

    // 8. delete
// write an SQL DELETE query to remove a specific record from the Students table
// we use a ? placeholder to safely bind the student_id parameter
    $query = "DELETE FROM Students WHERE student_id = ?";

    $stmt = $pdo->prepare($query);

    // execute the statement, passing an array with the ID of the student you want to delete
    $executeQuery = $stmt->execute([1]);

    // evaluate if the query executed successfully and output the result
    if ($executeQuery) {
        // Success
    } else {
        // Failed
    }

    // 9. update
// write an SQL UPDATE query to modify specific columns in the Students table
// we use ? placeholders to safely bind the new values and the target student_id
    $query = "UPDATE Students SET name = ?, grade_level = ? WHERE student_id = ?";

    $stmt = $pdo->prepare($query);

    // execute the statement, passing an array of values that correspond to the ? placeholders
// the order must match: new name, new grade level, and finally the target student_id
    $executeQuery = $stmt->execute(["Alice Johnson", "11th Grade", 1]);

    // evaluate if the query executed successfully and output the result
    if ($executeQuery) {
        // Success
    } else {
        // Failed
    }


    // 10. Showing the query results in an HTML table
// We execute a query and assign it to a variable to be rendered into the HTML table below
    $query = "SELECT 
            Students.name AS student_name,
            Visits.visit_date,
            Visits.symptoms,
            Medicines.name AS medicine_name,
            Treatments.dosage
          FROM Treatments
          JOIN Visits ON Treatments.visit_id = Visits.visit_id
          JOIN Students ON Visits.student_id = Students.student_id
          JOIN Medicines ON Treatments.medicine_id = Medicines.medicine_id";

    $stmt = $pdo->prepare($query);
    $executeQuery = $stmt->execute();

    if ($executeQuery) {
        $clinicStats = $stmt->fetchAll();
    } else {
        echo "Query failed";
    }

    ?>
    <h3>10. HTML Table - Clinic Records Overview</h3>
    <table>
        <tr>
            <th>Student Name</th>
            <th>Visit Date</th>
            <th>Symptoms</th>
            <th>Medicine Name</th>
            <th>Dosage</th>
        </tr>
        <?php foreach ($clinicStats as $row) { ?>
            <tr>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['visit_date']; ?></td>
                <td><?php echo $row['symptoms']; ?></td>
                <td><?php echo $row['medicine_name']; ?></td>
                <td><?php echo $row['dosage']; ?></td>

            </tr>
        <?php } ?>
    </table>
</body>

</html>