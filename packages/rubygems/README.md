# strength_standards

Ruby library for classifying powerlifting lifts (Squat, Bench Press, Deadlift, Overhead Press, Total) into Untrained, Novice, Intermediate, Advanced, and Elite tiers based on bodyweight and sex.

Full interactive benchmarks: [Strength Standards](https://dotscalculator.com/strength-standards).

## Usage
```ruby
require "strength_standards"

puts StrengthStandards.classify(bodyweight: 83, lifted: 180, sex: :male, lift: :squat)
puts StrengthStandards.thresholds(bodyweight: 63, sex: :female, lift: :deadlift)
```

## Links
- Homepage: [Strength Standards](https://dotscalculator.com/strength-standards)
- Source: https://github.com/nbkdevs/strength-standards
