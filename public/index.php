<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
$name = "";
$email = "";
$message = "";
$error = [];

if($_SERVER["REQUEST_METHOD"] === "POST"){
  $name = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $message = trim($_POST["message"] ?? "");
  if(!validate_required($name))
    $error["name"] = "name is required";
  elseif(!validate_length($name, 2, 60))
    $error["name"] = "name must be 2 to 60 in characters";
  if(!validate_email($email))
    $error["email"] = "inter a valid email";
  if(!validate_required($message))
    $error["message"] = "message is required";
  elseif(!validate_length($message, 10, 1000))
    $error["message"] = "message  must be 10 to 1000 in characters";
  if(empty($error)){
    header("Location: success.php", true, 303);
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?=htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>"></label><br>
    <?php if(isset($error["name"])): ?>
      <p><?=htmlspecialchars($error["name"], ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <label>Email <input type="email" name="email" value="<?=htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"></label><br>
    <?php if(isset($error["email"])): ?>
      <p><?=htmlspecialchars($error["email"], ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <label>Message <textarea name="message"><?=htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></textarea></label><br>
    <?php if(isset($error["message"])): ?>
      <p><?=htmlspecialchars($error["message"], ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <button type="submit">Send</button>
  </form>
</body>
</html>
