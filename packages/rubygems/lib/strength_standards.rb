# frozen_string_literal: true

# Bodyweight-relative powerlifting strength standards.
# Reference: https://dotscalculator.com/strength-standards
module StrengthStandards
  VERSION = "1.0.0"

  MULTIPLIERS = {
    male: {
      squat:    [1.25, 1.50, 2.00, 2.50],
      bench:    [1.00, 1.25, 1.50, 2.00],
      deadlift: [1.50, 2.00, 2.50, 3.00],
      ohp:      [0.65, 0.85, 1.10, 1.40],
      total:    [3.75, 4.75, 6.00, 7.50]
    },
    female: {
      squat:    [0.95, 1.25, 1.60, 2.05],
      bench:    [0.65, 0.85, 1.15, 1.50],
      deadlift: [1.15, 1.50, 1.95, 2.45],
      ohp:      [0.45, 0.65, 0.85, 1.10],
      total:    [2.75, 3.60, 4.70, 6.00]
    }
  }.freeze

  def self.thresholds(bodyweight:, sex:, lift:)
    s = sex.to_s.strip.downcase.to_sym
    l = lift.to_s.strip.downcase.to_sym
    mults = MULTIPLIERS.dig(s, l)
    raise ArgumentError, "Unsupported sex (#{sex}) or lift (#{lift})" unless mults
    raise ArgumentError, "Bodyweight must be positive" unless bodyweight.to_f > 0

    bw = bodyweight.to_f
    {
      novice: (bw * mults[0]).round(1),
      intermediate: (bw * mults[1]).round(1),
      advanced: (bw * mults[2]).round(1),
      elite: (bw * mults[3]).round(1)
    }
  end

  def self.classify(bodyweight:, lifted:, sex:, lift:)
    t = thresholds(bodyweight: bodyweight, sex: sex, lift: lift)
    val = lifted.to_f
    ratio = (val / bodyweight.to_f).round(2)

    if val >= t[:elite]
      { tier: "Elite", ratio: ratio, next_tier: nil, next_target: nil }
    elsif val >= t[:advanced]
      { tier: "Advanced", ratio: ratio, next_tier: "Elite", next_target: t[:elite] }
    elsif val >= t[:intermediate]
      { tier: "Intermediate", ratio: ratio, next_tier: "Advanced", next_target: t[:advanced] }
    elsif val >= t[:novice]
      { tier: "Novice", ratio: ratio, next_tier: "Intermediate", next_target: t[:intermediate] }
    else
      { tier: "Untrained", ratio: ratio, next_tier: "Novice", next_target: t[:novice] }
    end
  end
end
