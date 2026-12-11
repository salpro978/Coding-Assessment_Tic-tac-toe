# Tic-Tac-Toe

A simple two-player tic-tac-toe game I built in plain PHP for a coding assessment. Game state lives in the PHP session, and a bit of JavaScript sends each move with `fetch` so the board updates without a full page reload.

## Project structure

```
api/
  game.php    game logic: session state, move validation, win check
  index.php   the page itself, plus the fetch script
style.css     board layout and a few Bootstrap overrides
vercel.json   config for deploying PHP on Vercel
```

I kept the logic in `game.php` and the HTML in `index.php` so the page template stays easy to read.

## How it works

**Board.** The board is a flat array of 9 strings, created with `array_fill(0, 9, '')`. An empty string means the cell is free. The cells are numbered like this:

```
0 | 1 | 2
3 | 4 | 5
6 | 7 | 8
```

I went with a flat array instead of a 3x3 one because every winning line becomes a set of three indices, and the array converts to JSON as-is.

**Win check.** `winChecker()` goes through the 8 possible lines (3 rows, 3 columns, 2 diagonals). It returns `'X'` or `'O'` for a win, `'Tie'` when the board is full, and `null` while the game is still going. It takes the board as an argument instead of reading the session, so it's easy to test on its own.

**State.** `board`, `turn` and `winner` are stored in `$_SESSION`. At the top of `game.php` I bind them to local variables by reference (`$board = &$_SESSION['board']`), so the rest of the code can use the short names and changes are saved to the session automatically.

**Validation.** The server doesn't rely on the disabled buttons in the UI. A move only goes through if the game isn't over, the cell number is between 0 and 8, and the cell is empty. Anything else is ignored, even a request sent by hand.

**Requests.** The page can be used two ways:

- Without JavaScript, the buttons submit a normal form. After handling the move, the server redirects back to the page (Post/Redirect/Get), so refreshing doesn't resubmit the move.
- With JavaScript, clicks are sent with `fetch` and an `X-Requested-With: fetch` header. In that case the server returns JSON (`board`, `winner`, `turn`) and the script updates the board in place.

Both paths go through the same validation code.
