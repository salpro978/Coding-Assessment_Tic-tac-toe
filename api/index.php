<?php require_once __DIR__ . '/game.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="/style.css" rel="stylesheet">
  <title>Tic-tac-toe</title>
</head>

<body class="d-flex flex-column align-items-center justify-content-center min-vh-100 bg-light">
  <h2>
    <?php
    if ($winner === 'Tie') echo "Tie!";
    elseif ($winner) echo "The winner: " . $winner;
    else echo "Turn: " . $turn;
    ?>
  </h2>

  <form method="post" class="board">
    <?php foreach ($board as $i => $value): ?>
      <button class="btn btn-outline-dark fw-bold" name="fill" value="<?= $i ?>" <?= ($value !== '' || $winner) ? 'disabled' : '' ?>>
        <?= $value ?>
      </button>
    <?php endforeach ?>
  </form>

  <p><a href="?reset=1" class="btn btn-primary mt-4">Play Again</a></p>

  <a href="https://github.com/salpro978/Coding-Assessment_Tic-tac-toe"
    target="_blank" rel="noopener noreferrer"
    class="position-fixed bottom-0 start-0 m-3 text-dark">
    <i class="bi bi-github fs-4"></i>
  </a>

  <script>
    const form = document.querySelector('.board');
    const statusText = document.querySelector('h2');

    form.addEventListener('click', async (e) => {
      const btn = e.target.closest('button');
      if (!btn || btn.disabled) return;
      e.preventDefault();

      const res = await fetch('', {
        method: 'POST',
        headers: {
          'X-Requested-With': 'fetch'
        },
        body: new URLSearchParams({
          fill: btn.value
        }),
      });
      render(await res.json());
    });

    function render({
      board,
      winner,
      turn
    }) {
      form.querySelectorAll('button').forEach((b, i) => {
        b.textContent = board[i];
        b.disabled = board[i] !== '' || winner !== null;
      });
      statusText.textContent =
        winner === 'Tie' ? 'Tie!' :
        winner ? 'The winner: ' + winner :
        'Turn: ' + turn;
    }
  </script>
</body>

</html>