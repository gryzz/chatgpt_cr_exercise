# Number Stats

Simple PHP utility to compute basic statistics over a list of numbers.

## Usage
- Run a local PHP server: `php -S localhost:8080 -t public`
- Open: `http://localhost:8080?numbers=1,2,2,3,10`
- Or:   `http://localhost:8080?file=/var/data/nums.csv`

Returns JSON with: count, min, max, mean, median, mode, stddev.

## Notes
- No external libs.
- Numbers are integers.
- The code is intentionally simple for speed.
