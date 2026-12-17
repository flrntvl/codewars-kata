# Codewars Kata

[![Codewars profile](https://www.codewars.com/users/flrntvl/badges/large)](https://www.codewars.com/users/flrntvl)

My personal solutions to [Codewars](https://www.codewars.com) kata.

> [!WARNING]
> **Please don't use these solutions to pass the kata yourself.**
> Copying a solution teaches you nothing and spoils the challenge. Codewars is only worth it if you struggle through the problems on your own. Try first, and come back here only to compare approaches once you've solved the kata.

## Why this repo exists

- **Staying sharp**: solving kata regularly keeps my algorithmic thinking and my knowledge of each language's syntax in shape.
- **Keeping a record**: it's a log of what I've solved and how I approached each problem.
- **Sharing my approach**: anyone curious about how I tackle problems is welcome to have a look.

All solutions are written by hand, without AI assistance.

## Structure

Solutions are grouped by language, then by difficulty (kyu). For example:

```
php/
├── 8-kyu/
│   ├── function-1-hello-world.php
│   └── ...
├── 7-kyu/
│   └── ...
└── ...
```

- One file per kata.
- Each file contains a link to the kata in a comment at the top. The problem statements are not copied here.

### File naming

Files are named after the kata title in kebab-case, which matches the kata's slug on Codewars:

- lowercase only;
- spaces and separators (` - `, `_`, `/`) become a single hyphen;
- punctuation (`,` `!` `?` `.` `'` `:` …) is removed;
- accented letters lose their accents (`é` → `e`);
- numbers are kept;
- the extension is the language's usual one (`.php`, `.py`, `.js`…).

| Kata title | Kyu | File |
|---|---|---|
| Function 1 - hello world | 8 | `php/8-kyu/function-1-hello-world.php` |
| Hello, Name or World! | 8 | `php/8-kyu/hello-name-or-world.php` |

## Environment

- **PHP**: solutions target PHP 8 and use `declare(strict_types=1);`.

## Commit conventions

Commits follow [Conventional Commits](https://www.conventionalcommits.org): `type(scope): description`, in the imperative mood, lowercase, with no trailing period.

For solutions, the scope matches the folder path (`<language>/<kyu>`):

| Type | Use | Example |
|---|---|---|
| `feat` | New solution | `feat(php/8-kyu): solve 'Function 1 - hello world'` |
| `refactor` | Improved solution | `refactor(php/8-kyu): simplify 'Function 1 - hello world'` |
| `fix` | Corrected solution | `fix(php/7-kyu): handle empty string in 'Vowel Count'` |
| `docs` | README and documentation | `docs: update structure section` |
| `chore` | Maintenance, config, license | `chore: add MIT license` |

## Disclaimer

This repository is not affiliated with or endorsed by Codewars. The kata belong to their respective authors. Only the solutions are mine.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE).
