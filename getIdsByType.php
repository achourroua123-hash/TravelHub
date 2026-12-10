<?php
// Include the database configuration file
require_once 'app/config.php';

// Check if the type is passed as a GET parameter
if (isset($_GET['type'])) {
    // Get the selected type from the GET parameters
    $type = $_GET['type'];

    // Define the table name based on the selected type
    switch ($type) {
        case '1':
            $tableName = 'hotels';
            break;
        case '2':
            $tableName = 'vols';
            break;
        case '3':
            $tableName = 'voitures';
            break;
        case '4':
            $tableName = 'tours';
            break;
        default:
            // If the type is not valid, return an error response
            http_response_code(400);
            echo 'Type invalide.';
            exit(); // Terminate the script
    }

    // Fetch data from the database using the provided function
    $result = $ReservationController->getAllByTableName($tableName);

    if ($result === false) {
        // If an error occurred during the query execution, return an error response
        http_response_code(500); // Internal Server Error
        echo 'Erreur lors de la récupération des données.';
    } else {
        // Generate HTML options directly
        while ($row = mysqli_fetch_assoc($result)) {
            switch ($type) {
                case '1':
                    echo "<option value='{$row['idH']}'>{$row['nom']}</option>";
                    break;
                case '2':
                    echo "<option value='{$row['idV']}'>{$row['destination']}</option>";
                    break;
                case '3':
                    echo "<option value='{$row['idVo']}'>{$row['reference']}-{$row['model']}</option>";
                    break;
                case '4':
                    echo "<option value='{$row['idT']}'>{$row['destination']}</option>";
                    break;
                default:
                    // If the type is not valid, return an error response
                    http_response_code(400);
                    echo 'Type invalide.';
                    exit(); // Terminate the script
            }
        }
    }
} else {
    // If the type is not specified, return an error response
    http_response_code(400);
    echo 'Le type n\'a pas été spécifié.';
}