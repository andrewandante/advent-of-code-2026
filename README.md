# Advent of Code 2026 - the PHP, no Claude edition

## Running things

1. Change into the Directory for the Day
2. Make sure you've got your `example.txt` and `input.txt` loaded.
3. Run `php "part1.php"` or whatever

## CLI Hacks

Remember to include `require '../cli_hacks.php';` at the top of each PHP file. It gives you:

- CLI flags
  - `-e` or `--example` to use `example.txt` is input, rather than `input.txt`
  - `-d` or `--debug` to `var_dump()` anything wrapped in the `$debug()` anonymous function
- variable `$input` with the file loaded
- anonymous `$debug()` function
- anything else I feel like throwing in there