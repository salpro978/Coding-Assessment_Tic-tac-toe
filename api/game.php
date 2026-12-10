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
    header('Location: ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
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

if (isset($_POST['fill'])) {
  $cellNum = (int) $_POST['fill'];
  if ($winner === null && $cellNum >= 0 && $cellNum < 9 && $board[$cellNum] === '') {
    $board[$cellNum] = $turn;
    $winner = winChecker($board);
    $turn = $turn === 'X' ? 'O' : 'X';
  }

  if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
    header('Content-Type: application/json');
    echo json_encode(['board' => $board, 'winner' => $winner, 'turn' => $turn]);
    exit;
  }

  header('Location: ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
  exit;
}
