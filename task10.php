<?php
require_once 'config/connection.php';

$sql = "SELECT * FROM journal_entries ORDER BY entry_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal 📔</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo"> My Journal</h1>
            <p class="tagline">Capture your thoughts, dreams, and memories</p>
        </div>
    </header>

    <div class="container my-5">
        <div class="text-center mb-4">
            <button class="btn btn-primary btn-lg add-entry-btn" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                <i class="fas fa-plus-circle"></i> New Entry
            </button>
        </div>

       <!-- Journal Entries Grid -->
<div class="row g-4" id="journalGrid">
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="journal-card">
                    <div class="card-header-custom">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <span class="entry-date">
                            <i class="far fa-calendar"></i> 
                            <?php echo date('M d, Y', strtotime($row['entry_Date'])); ?>
                        </span>
                    </div>
                    <div class="card-body-custom">
                        <p class="card-text">
                            <?php 
                            $content = htmlspecialchars($row['content']);
                            echo strlen($content) > 150 ? substr($content, 0, 150) . '...' : $content;
                            ?>
                        </p>
                    </div>
                    <div class="card-footer-custom">
                        <?php
                        // Prepare data with formatted date for view modal
                        $viewData = [
                            'id' => $row['id'],
                            'title' => $row['title'],
                            'content' => $row['content'],
                            'entry_Date' => $row['entry_Date'],
                            'formatted_date' => date('F j, Y', strtotime($row['entry_Date']))
                        ];
                        ?>
                        <button class="btn btn-sm btn-info view-btn" 
                                onclick='viewEntry(<?php echo json_encode($viewData); ?>)'>
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-sm btn-warning edit-btn" 
                                onclick='editEntry(<?php echo json_encode($row); ?>)'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" 
                                onclick="deleteEntry(<?php echo $row['id']; ?>)">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>No entries yet</h3>
                <p>Start your journaling journey by creating your first entry!</p>
            </div>
        </div>
    <?php endif; ?>
</div>
    </div>

    <div class="modal fade" id="addEntryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-pen"></i> New Journal Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addEntryForm" method="POST" action="includes/create.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="8" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewEntryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" id="viewDate"></p>
                    <div id="viewContent" class="view-content"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editEntryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Journal Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editEntryForm" method="POST" action="includes/update.php">
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editTitle" class="form-label">Title</label>
                            <input type="text" class="form-control" id="editTitle" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="editContent" class="form-label">Content</label>
                            <textarea class="form-control" id="editContent" name="content" rows="8" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/script.js"></script>
</body>
</html>