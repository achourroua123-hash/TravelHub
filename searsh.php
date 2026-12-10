<?php
if (isset($_GET['query'])) {
 
 
  

  $query = $_GET['query'];

  // Assuming getChambreById returns an array of chambre(s) matching the query
  $searchResults = $ChambreController->getChambreById($query);

  // Generate HTML for search results
  foreach ($searchResults as $chambre) {
    // Output HTML for each search result
    echo '<div>' . $chambre['prix'] . '</div>';
  }
} else {
  // Handle if query is not set
  echo 'No search query provided';
}
?>
