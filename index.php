<?php
session_start();

$board = &$_SESSION['board'];
$winner = &$_SESSION['winner'];
$turn = &$_SESSION['turn'];

if ($board === null || isset($_GET['reset'])) {
  $board = array_fill(0, 9, '');
  $turn = 'X';
  $winner = null;

  if (isset($_GET['reset'])) {
    header('Location: ' . strtok($_SERVER['REQUEST_URI']) . '/');
    exit;
  }
}

function winChecker(array $board): ?string
{
  $cond = [
    [0, 1, 2],
    [3, 4, 5],
    [6, 7, 8],
    [0, 3, 6],
    [1, 4, 7],
    [2, 5, 8],
    [0, 4, 8],
    [2, 4, 6]
  ];

  foreach ($cond as [$a, $b, $c])
    if ($board[$a] !== '' && $board[$a] === $board[$b] && $board[$a] === $board[$c])
      return $board[$a];

  return in_array('', $board, true) ? null : 'Tie';
}

if (isset($_POST['fill']) && $winner === null) {
  $cellNum = (int) $_POST['fill'];
  if ($cellNum >= 0 && $cellNum < 9 && $_SESSION['board'][$cellNum] === '') {
    $board[$cellNum] = $turn;
    $winner = winChecker($board);
    $turn = $turn === 'X' ? 'O' : 'X';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .grid {
      display: grid;
      grid-template-columns: repeat(3, 100px);
      grid-template-rows: repeat(3, 100px);
      gap: 0px;
      padding: 10px;
      font-size: 20px;
    }
  </style>
  <title>Tic-tac-toe Assessment test</title>
</head>

<body>
  <h2>
    <?php
    if ($winner === 'Tie') echo "Tie!";
    elseif ($winner) echo "The winner: " . $winner;
    else echo "Turn: " . $turn;
    ?>
  </h2>

  <form method="post" class="grid">
    <?php foreach ($board as $i => $value): ?>
      <button name="fill" value="<?= $i ?>" <?= ($value !== '' || $winner) ? 'disabled' : '' ?>>
        <?= $value ?>
      </button>
    <?php endforeach ?>
  </form>

  <p><a href="?reset=1">Main lagi</a></p>
</body>

</html>