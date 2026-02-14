<?php
require_once "config/db.php";

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM faqs WHERE id = $id");
$faq = mysqli_fetch_assoc($result);

if (isset($_POST['update_faq'])) {

    $question = trim($_POST['question']);
    $answer = trim($_POST['answer']);

    if (!empty($question) && !empty($answer)) {
        mysqli_query(
            $conn,
            "UPDATE faqs SET question='$question', answer='$answer' WHERE id=$id"
        );
        header("Location: faq_list.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit FAQ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<section class="hero-section">
  <div class="container admin-wrap">

    <div class="property-card">
      <h3>Edit FAQ</h3>

      <form method="POST">
        <label>Question</label>
        <input type="text" name="question" class="form-control mb-3"
               value="<?= htmlspecialchars($faq['question']); ?>" required>

        <label>Answer</label>
        <textarea name="answer" class="form-control mb-4" rows="4" required><?= htmlspecialchars($faq['answer']); ?></textarea>

        <button type="submit" name="update_faq" class="btn btn-cta">
          Update FAQ
        </button>
      </form>

    </div>

  </div>
</section>

</body>
</html>
