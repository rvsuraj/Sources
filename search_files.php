<?php
// Database connection (adjust as needed)
include('includes/config.php');

$searchResults = [];
if (isset($_POST['search'])) {
    // Get search term
    $searchTerm = $_POST['searchTerm'];
    
    // Search for the term in file names, content, or tags
    $query = "SELECT * FROM file_index WHERE file_name LIKE '%$searchTerm%' OR file_content LIKE '%$searchTerm%' OR file_tags LIKE '%$searchTerm%'";
    $result = mysqli_query($conn, $query);
    
    // Store results
    while ($row = mysqli_fetch_assoc($result)) {
        $searchResults[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Files</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .highlight {
            background-color: yellow;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Search Files</h2>
        
        <!-- Search Form -->
        <form method="POST" class="mb-4">
            <div class="form-group">
                <label for="searchTerm">Enter Search Term:</label>
                <input type="text" name="searchTerm" id="searchTerm" class="form-control" required>
            </div>
            <button type="submit" name="search" class="btn btn-primary mt-3">Search</button>
        </form>

        <?php if (!empty($searchResults)) { ?>
            <h3>Search Results:</h3>
            <ul class="list-group">
                <?php foreach ($searchResults as $result) { ?>
                    <li class="list-group-item">
                        <a href="file_view.php?path=<?php echo urlencode($result['file_path']); ?>" target="_blank">
                            <?php
                            // Highlight the search term in the file name or content
                            echo str_ireplace($_POST['searchTerm'], "<span class='highlight'>{$_POST['searchTerm']}</span>", $result['file_name']);
                            ?>
                        </a>
                        <p>Tags: <?php echo $result['file_tags']; ?></p>
                    </li>
                <?php } ?>
            </ul>
        <?php } else if (isset($searchTerm)) { ?>
            <p>No results found for "<strong><?php echo htmlspecialchars($searchTerm); ?></strong>".</p>
        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
